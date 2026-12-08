<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Audit;
use App\Models\Customer;
use Flight;
use PDOException;

final class CustomerController extends Controller
{
    private const PER_PAGE = 10;

    public function index(): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        $search = trim((string) Flight::request()->query->search);
        $page = max(1, (int) Flight::request()->query->page);
        $result = Customer::paginate($search, $page, self::PER_PAGE);
        $pages = max(1, (int) ceil($result['total'] / self::PER_PAGE));
        $page = min($page, $pages);

        if ((int) Flight::request()->query->page > $pages) {
            $result = Customer::paginate($search, $page, self::PER_PAGE);
        }

        $this->render('customers/index', [
            'title' => 'Clients',
            'customers' => $result['rows'],
            'total' => $result['total'],
            'search' => $search,
            'page' => $page,
            'pages' => $pages,
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function create(): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        $this->render('customers/form', [
            'title' => 'Nouveau client',
            'customer' => [],
            'action' => '/customers',
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function store(): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        Csrf::verify();
        $data = $this->validatedData();
        if (isset($data['errors'])) {
            $this->render('customers/form', [
                'title' => 'Nouveau client', 'customer' => $data['customer'],
                'errors' => $data['errors'], 'action' => '/customers', 'csrfToken' => Csrf::token(),
            ]);
            return;
        }

        try {
            $id = Customer::create($data['values']);
        } catch (PDOException $exception) {
            if (!str_contains($exception->getMessage(), 'UNIQUE constraint failed: customers.cin_number')) {
                throw $exception;
            }
            $this->render('customers/form', [
                'title' => 'Nouveau client', 'customer' => $data['customer'],
                'errors' => ['Ce numéro CIN est déjà associé à un client.'],
                'action' => '/customers', 'csrfToken' => Csrf::token(),
            ]);
            return;
        }

        Audit::record('customer.created:' . $id);
        Auth::flash('success', 'Client créé.');
        $this->redirect('/customers/' . $id);
    }

    public function show(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        $customer = Customer::findActive((int) $id);
        if ($customer === null) {
            $this->notFound();
            return;
        }

        $this->render('customers/show', [
            'title' => 'Fiche client',
            'customer' => $customer,
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function edit(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        $customer = Customer::findActive((int) $id);
        if ($customer === null) {
            $this->notFound();
            return;
        }

        $this->render('customers/form', [
            'title' => 'Modifier le client',
            'customer' => $customer,
            'action' => '/customers/' . (int) $id,
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function update(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        Csrf::verify();
        $customer = Customer::findActive((int) $id);
        if ($customer === null) {
            $this->notFound();
            return;
        }

        $data = $this->validatedData();
        if (isset($data['errors'])) {
            $this->render('customers/form', [
                'title' => 'Modifier le client', 'customer' => $data['customer'],
                'errors' => $data['errors'], 'action' => '/customers/' . (int) $id,
                'csrfToken' => Csrf::token(),
            ]);
            return;
        }

        try {
            Customer::update((int) $id, $data['values']);
        } catch (PDOException $exception) {
            if (!str_contains($exception->getMessage(), 'UNIQUE constraint failed: customers.cin_number')) {
                throw $exception;
            }
            $this->render('customers/form', [
                'title' => 'Modifier le client', 'customer' => $data['customer'],
                'errors' => ['Ce numéro CIN est déjà associé à un client.'],
                'action' => '/customers/' . (int) $id, 'csrfToken' => Csrf::token(),
            ]);
            return;
        }

        Audit::record('customer.updated:' . (int) $id);
        Auth::flash('success', 'Client mis à jour.');
        $this->redirect('/customers/' . (int) $id);
    }

    public function delete(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER]);
        Csrf::verify();
        $customer = Customer::findActive((int) $id);
        if ($customer === null) {
            $this->notFound();
            return;
        }

        if (Customer::hasOpenRentals((int) $id)) {
            Auth::flash('error', 'Ce client a une réservation confirmée ou une location en cours : archivage impossible.');
            $this->redirect('/customers/' . (int) $id);
            return;
        }

        Customer::archive((int) $id);
        Audit::record('customer.archived:' . (int) $id);
        Auth::flash('success', 'Client placé dans les archives.');
        $this->redirect('/customers');
    }

    private function validatedData(): array
    {
        $customer = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'first_name' => trim((string) ($_POST['first_name'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'address' => trim((string) ($_POST['address'] ?? '')),
            'cin_number' => trim((string) ($_POST['cin_number'] ?? '')),
        ];
        $errors = [];

        if ($customer['name'] === '' || mb_strlen($customer['name']) > 120) {
            $errors[] = 'Le nom est obligatoire et ne doit pas dépasser 120 caractères.';
        }
        if ($customer['first_name'] === '' || mb_strlen($customer['first_name']) > 120) {
            $errors[] = 'Le prénom est obligatoire et ne doit pas dépasser 120 caractères.';
        }
        if ($customer['phone'] === '' || mb_strlen($customer['phone']) > 40) {
            $errors[] = 'Le téléphone est obligatoire et ne doit pas dépasser 40 caractères.';
        }
        if ($customer['email'] !== '' && !filter_var($customer['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Saisissez une adresse e-mail valide.';
        }
        if ($customer['cin_number'] !== '' && mb_strlen($customer['cin_number']) > 80) {
            $errors[] = 'Le numéro CIN ne doit pas dépasser 80 caractères.';
        }

        $values = $customer;
        foreach (['email', 'address', 'cin_number'] as $optional) {
            $values[$optional] = $values[$optional] === '' ? null : $values[$optional];
        }

        return $errors === []
            ? ['values' => $values, 'customer' => $customer]
            : ['errors' => $errors, 'customer' => $customer];
    }
}
