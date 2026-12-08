<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Audit;
use App\Models\RentalService;
use App\Models\Reservation;
use DateTimeImmutable;
use DomainException;
use PDOException;

final class RentalController extends Controller
{
    public function payments(): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        $this->render('payments/index', ['title' => 'Historique des paiements', 'payments' => RentalService::allPayments()]);
    }

    public function contract(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        Csrf::verify();
        $reservation = Reservation::findDetailed((int) $id);
        if ($reservation === null) {
            $this->notFound();
            return;
        }
        $mileage = filter_var($_POST['departure_mileage'] ?? null, FILTER_VALIDATE_INT);
        $terms = trim((string) ($_POST['terms'] ?? ''));
        if ($mileage === false || $mileage < 0 || mb_strlen($terms) > 2000) {
            Auth::flash('error', 'Kilométrage ou conditions du contrat invalides.');
            $this->redirect('/reservations/' . (int) $id);
            return;
        }
        try {
            RentalService::createContract((int) $id, $mileage, $terms);
        } catch (DomainException $exception) {
            Auth::flash('error', $exception->getMessage() === 'contract_exists'
                ? 'Un contrat existe déjà pour cette réservation.'
                : 'Le contrat ne peut être créé que pour une réservation confirmée ou une location active.');
            $this->redirect('/reservations/' . (int) $id);
            return;
        }
        Audit::record('rental.contract_created:' . (int) $id);
        Auth::flash('success', 'Contrat créé.');
        $this->redirect('/reservations/' . (int) $id);
    }

    public function payment(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        Csrf::verify();
        if (Reservation::find((int) $id) === null) {
            $this->notFound();
            return;
        }
        $amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_INT);
        $method = (string) ($_POST['payment_method'] ?? '');
        try {
            if ($amount === false) {
                throw new DomainException('payment_invalid');
            }
            RentalService::addPayment((int) $id, $amount, $method);
        } catch (DomainException $exception) {
            $message = match ($exception->getMessage()) {
                'payment_exceeds_balance' => 'Le paiement dépasse le montant restant à régler.',
                'payment_status' => 'Le paiement est disponible uniquement pour une réservation confirmée, une location en cours ou terminée.',
                default => 'Saisissez un montant et un mode de paiement valides.',
            };
            Auth::flash('error', $message);
            $this->redirect('/reservations/' . (int) $id);
            return;
        }
        Audit::record('rental.payment_recorded:' . (int) $id);
        Auth::flash('success', 'Paiement enregistré (simulation, aucun service bancaire connecté).');
        $this->redirect('/reservations/' . (int) $id);
    }

    public function returnVehicle(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        Csrf::verify();
        if (Reservation::find((int) $id) === null) {
            $this->notFound();
            return;
        }
        $dateInput = (string) ($_POST['return_date'] ?? '');
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $dateInput);
        $mileage = filter_var($_POST['mileage'] ?? null, FILTER_VALIDATE_INT);
        $extraFee = filter_var($_POST['extra_fee'] ?? '0', FILTER_VALIDATE_INT);
        $condition = (string) ($_POST['vehicle_condition'] ?? '');
        $damages = trim((string) ($_POST['damages'] ?? ''));
        if ($date === false || $date->format('Y-m-d\TH:i') !== $dateInput || $mileage === false || $extraFee === false || mb_strlen($damages) > 1000) {
            Auth::flash('error', 'Les informations du retour sont invalides.');
            $this->redirect('/reservations/' . (int) $id);
            return;
        }
        try {
            RentalService::recordReturn(
                (int) $id,
                $date->format('Y-m-d H:i:s'),
                $mileage,
                $condition,
                $damages === '' ? null : $damages,
                $extraFee
            );
        } catch (DomainException $exception) {
            Auth::flash('error', 'Le retour est possible uniquement pour une location active, avec un kilométrage et des frais valides.');
            $this->redirect('/reservations/' . (int) $id);
            return;
        } catch (PDOException $exception) {
            if (!str_contains($exception->getMessage(), 'UNIQUE constraint failed: returns.order_id')) {
                throw $exception;
            }
            Auth::flash('error', 'Un retour est déjà enregistré pour cette location.');
            $this->redirect('/reservations/' . (int) $id);
            return;
        }
        Audit::record('rental.return_recorded:' . (int) $id);
        Auth::flash('success', 'Retour enregistré. La location est terminée.');
        $this->redirect('/reservations/' . (int) $id);
    }

}
