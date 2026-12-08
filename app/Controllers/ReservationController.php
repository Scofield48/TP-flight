<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Audit;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Reservation;
use DateTimeImmutable;
use DomainException;
use Flight;
use PDOException;

final class ReservationController extends Controller
{
    private const PER_PAGE = 10;

    public function index(): void
    {
        Auth::requireRole([Auth::ROLE_USER, Auth::ROLE_MANAGER]);
        $status = (string) Flight::request()->query->status;
        if (!in_array($status, ['', 'en_attente', 'confirmee', 'active', 'terminee', 'annulee'], true)) {
            $status = '';
        }
        $filters = ['status' => $status, 'search' => trim((string) Flight::request()->query->search)];
        $page = max(1, (int) Flight::request()->query->page);
        $userId = Auth::user()['role'] === Auth::ROLE_USER ? (int) Auth::user()['id'] : null;
        $result = Reservation::paginate($filters, $page, self::PER_PAGE, $userId);
        $pages = max(1, (int) ceil($result['total'] / self::PER_PAGE));
        $page = min($page, $pages);
        if ((int) Flight::request()->query->page > $pages) {
            $result = Reservation::paginate($filters, $page, self::PER_PAGE, $userId);
        }
        $this->render('reservations/index', [
            'title' => 'Réservations',
            'reservations' => $result['rows'],
            'total' => $result['total'],
            'filters' => $filters,
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole([Auth::ROLE_USER, Auth::ROLE_MANAGER]);
        $this->form();
    }

    public function store(): void
    {
        Auth::requireRole([Auth::ROLE_USER, Auth::ROLE_MANAGER]);
        Csrf::verify();
        $data = $this->input();
        if ($data['errors'] !== []) {
            $this->form($data['values'], $data['errors']);
            return;
        }

        try {
            $id = Reservation::create($data['values'] + ['user_id' => Auth::user()['id']]);
        } catch (DomainException $exception) {
            if (!in_array($exception->getMessage(), ['vehicle_period_conflict', 'vehicle_unavailable', 'customer_unavailable'], true)) {
                throw $exception;
            }
            $message = $exception->getMessage() === 'vehicle_period_conflict'
                ? 'Ce véhicule est déjà réservé pour une partie de cette période.'
                : 'Le client, le véhicule ou son tarif a changé. Vérifiez le formulaire et réessayez.';
            $this->form($data['values'], [$message]);
            return;
        } catch (PDOException $exception) {
            if (!str_contains($exception->getMessage(), 'vehicle_period_conflict')) {
                throw $exception;
            }
            $this->form($data['values'], ['Ce véhicule est déjà réservé pour une partie de cette période.']);
            return;
        }
        Audit::record('reservation.created:' . $id);
        Auth::flash('success', 'Réservation créée en attente de confirmation.');
        $this->redirect('/reservations/' . $id);
    }

    public function show(string $id): void
    {
        Auth::requireRole([Auth::ROLE_USER, Auth::ROLE_MANAGER]);
        $reservation = Reservation::findDetailed((int) $id);
        if ($reservation === null) {
            $this->notFound();
            return;
        }
        Auth::requireReservationAccess($reservation);
        $this->render('reservations/show', [
            'title' => 'Détail de la réservation',
            'reservation' => $reservation,
            'csrfToken' => Csrf::token(),
            'paymentTotals' => \App\Models\RentalService::paymentTotals((int) $id),
            'payments' => \App\Models\RentalService::paymentsForOrder((int) $id),
        ]);
    }

    public function edit(string $id): void
    {
        Auth::requireRole([Auth::ROLE_USER, Auth::ROLE_MANAGER]);
        $reservation = Reservation::findDetailed((int) $id);
        if ($reservation === null) {
            $this->notFound();
            return;
        }
        $this->assertCanEdit($reservation);
        if ($reservation['status'] !== 'en_attente') {
            Auth::flash('error', 'Seules les réservations en attente peuvent être modifiées.');
            $this->redirect('/reservations/' . (int) $id);
            return;
        }
        $this->form([
            'customer_id' => (int) $reservation['customer_id'],
            'product_id' => (int) $reservation['product_id'],
            'start_date' => $reservation['start_date'],
            'end_date' => $reservation['end_date'],
        ], [], '/reservations/' . (int) $id, 'Modifier la réservation');
    }

    public function update(string $id): void
    {
        Auth::requireRole([Auth::ROLE_USER, Auth::ROLE_MANAGER]);
        Csrf::verify();
        $reservation = Reservation::findDetailed((int) $id);
        if ($reservation === null) {
            $this->notFound();
            return;
        }
        $this->assertCanEdit($reservation);
        if ($reservation['status'] !== 'en_attente') {
            Auth::flash('error', 'Seules les réservations en attente peuvent être modifiées.');
            $this->redirect('/reservations/' . (int) $id);
            return;
        }
        $data = $this->input();
        if ($data['errors'] !== []) {
            $this->form($data['values'], $data['errors'], '/reservations/' . (int) $id, 'Modifier la réservation');
            return;
        }
        try {
            Reservation::updatePending((int) $id, $data['values']);
        } catch (DomainException $exception) {
            if (!in_array($exception->getMessage(), ['vehicle_period_conflict', 'vehicle_unavailable', 'customer_unavailable', 'reservation_not_pending', 'amount_overflow'], true)) {
                throw $exception;
            }
            $this->form($data['values'], ['La réservation n’a pas pu être modifiée : le véhicule ou le statut a changé.'], '/reservations/' . (int) $id, 'Modifier la réservation');
            return;
        }
        Audit::record('reservation.updated:' . (int) $id);
        Auth::flash('success', 'Réservation mise à jour.');
        $this->redirect('/reservations/' . (int) $id);
    }

    public function confirm(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        Csrf::verify();
        $reason = Reservation::blockingReason((int) $id);
        if ($reason !== null) {
            $this->statusError((int) $id, $reason);
            return;
        }

        try {
            if (!Reservation::changeStatus((int) $id, ['en_attente'], 'confirmee')) {
                $this->statusError((int) $id, 'Seules les réservations en attente peuvent être confirmées.');
                return;
            }
        } catch (PDOException $exception) {
            if (!str_contains($exception->getMessage(), 'vehicle_period_conflict')) {
                throw $exception;
            }
            $this->statusError((int) $id, 'La période n’est plus disponible ; la réservation n’a pas été confirmée.');
            return;
        }
        Audit::record('reservation.confirmed:' . (int) $id);
        Auth::flash('success', 'Réservation confirmée.');
        $this->redirect('/reservations/' . (int) $id);
    }

    public function start(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        Csrf::verify();
        $reservation = Reservation::findDetailed((int) $id);
        if ($reservation === null) {
            $this->notFound();
            return;
        }
        $today = date('Y-m-d');
        if ($today < $reservation['start_date'] || $today >= $reservation['end_date']) {
            Auth::flash('error', 'La location ne peut démarrer que pendant la période réservée.');
            $this->redirect('/reservations/' . (int) $id);
            return;
        }
        $reason = Reservation::blockingReason((int) $id, true);
        if ($reason !== null) {
            $this->statusError((int) $id, $reason);
            return;
        }

        if (!Reservation::changeStatus((int) $id, ['confirmee'], 'active')) {
            $this->statusError((int) $id, 'Seule une réservation confirmée peut démarrer.');
            return;
        }
        Audit::record('reservation.started:' . (int) $id);
        Auth::flash('success', 'La location est maintenant active.');
        $this->redirect('/reservations/' . (int) $id);
    }

    public function cancel(string $id): void
    {
        Auth::requireRole([Auth::ROLE_USER, Auth::ROLE_MANAGER]);
        Csrf::verify();
        $reservation = Reservation::findDetailed((int) $id);
        if ($reservation === null) {
            $this->notFound();
            return;
        }
        Auth::requireReservationAccess($reservation);
        if (!Reservation::changeStatus((int) $id, ['en_attente', 'confirmee'], 'annulee')) {
            $this->statusError((int) $id, 'Cette réservation ne peut plus être annulée.');
            return;
        }
        Audit::record('reservation.cancelled:' . (int) $id);
        Auth::flash('success', 'Réservation annulée ; le véhicule est de nouveau réservable.');
        $this->redirect('/reservations/' . (int) $id);
    }

    private function form(array $values = [], array $errors = [], string $action = '/reservations', string $title = 'Nouvelle réservation'): void
    {
        $this->render('reservations/form', [
            'title' => $title,
            'action' => $action,
            'values' => $values,
            'errors' => $errors,
            'customers' => Auth::user()['role'] === Auth::ROLE_USER
                ? Customer::optionsForEmail(Auth::user()['email'])
                : Customer::options(),
            'products' => Product::reservationOptions(),
            'csrfToken' => Csrf::token(),
        ]);
    }

    private function assertCanEdit(array $reservation): void
    {
        Auth::requireReservationAccess($reservation);
    }

    private function input(): array
    {
        $values = [
            'customer_id' => (int) ($_POST['customer_id'] ?? 0),
            'product_id' => (int) ($_POST['product_id'] ?? 0),
            'start_date' => trim((string) ($_POST['start_date'] ?? '')),
            'end_date' => trim((string) ($_POST['end_date'] ?? '')),
        ];
        $errors = [];
        $customer = Auth::user()['role'] === Auth::ROLE_USER
            ? Customer::findActiveForEmail($values['customer_id'], Auth::user()['email'])
            : Customer::findActive($values['customer_id']);
        if ($customer === null) {
            $errors[] = 'Choisissez un client actif.';
        }
        $product = Product::findActive($values['product_id']);
        if ($product === null || $product['status'] !== 'disponible') {
            $errors[] = 'Choisissez un véhicule en service.';
        }
        $start = DateTimeImmutable::createFromFormat('!Y-m-d', $values['start_date']);
        $end = DateTimeImmutable::createFromFormat('!Y-m-d', $values['end_date']);
        if ($start === false || $end === false || $start->format('Y-m-d') !== $values['start_date']
            || $end->format('Y-m-d') !== $values['end_date'] || $start >= $end) {
            $errors[] = 'Les dates doivent être valides et la date de retour doit être postérieure au départ.';
            $days = 0;
        } else {
            $days = (int) $start->diff($end)->format('%a');
        }
        if ($product !== null && $days > 0 && $product['daily_price'] > intdiv(PHP_INT_MAX, $days)) {
            $errors[] = 'Le montant calculé dépasse la limite autorisée.';
        }
        if ($product !== null) {
            $values['daily_price'] = (int) $product['daily_price'];
            $values['total'] = $days * (int) $product['daily_price'];
            $values['days'] = $days;
        }

        return ['values' => $values, 'errors' => $errors];
    }

    private function statusError(int $id, string $message): void
    {
        if (Reservation::find($id) === null) {
            $this->notFound();
            return;
        }
        Auth::flash('error', $message);
        $this->redirect('/reservations/' . $id);
    }
}
