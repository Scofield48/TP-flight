<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Audit;
use App\Models\Category;
use App\Models\Product;
use Flight;
use PDOException;

final class ProductController extends Controller
{
    private const PER_PAGE = 10;

    public function index(): void
    {
        $sorts = ['registration', 'brand', 'year', 'daily_price'];
        $filters = [
            'search' => trim((string) Flight::request()->query->search),
            'category' => max(0, (int) Flight::request()->query->category),
            'status' => (string) Flight::request()->query->status,
            'sort' => (string) Flight::request()->query->sort,
            'direction' => strtoupper((string) Flight::request()->query->direction) === 'DESC' ? 'DESC' : 'ASC',
        ];
        if (!in_array($filters['sort'], $sorts, true)) {
            $filters['sort'] = 'registration';
        }
        if (!in_array($filters['status'], ['', 'disponible', 'maintenance'], true)) {
            $filters['status'] = '';
        }
        $page = max(1, (int) Flight::request()->query->page);
        $result = Product::paginate($filters, $page, self::PER_PAGE);
        $pages = max(1, (int) ceil($result['total'] / self::PER_PAGE));
        $page = min($page, $pages);
        if ((int) Flight::request()->query->page > $pages) {
            $result = Product::paginate($filters, $page, self::PER_PAGE);
        }

        $this->render('products/index', [
            'title' => 'Véhicules',
            'products' => $result['rows'],
            'total' => $result['total'],
            'filters' => $filters,
            'categories' => Category::all(),
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER, Auth::ROLE_ADMIN]);
        $this->form();
    }

    public function store(): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER, Auth::ROLE_ADMIN]);
        Csrf::verify();
        $data = $this->input();
        if ($data['errors'] === []) {
            try {
                $id = Product::create($data['values']);
                Audit::record('product.created:' . $id);
                Auth::flash('success', 'Véhicule créé.');
                $this->redirect('/products/' . $id);
                return;
            } catch (PDOException $exception) {
                if (!str_contains($exception->getMessage(), 'UNIQUE constraint failed: products.registration')) {
                    throw $exception;
                }
                $data['errors'][] = 'Cette immatriculation est déjà enregistrée.';
            }
        }
        $this->form($data['product'], $data['errors']);
    }

    public function show(string $id): void
    {
        $product = Product::findActive((int) $id);
        if ($product === null) {
            $this->notFound();
            return;
        }
        $this->render('products/show', [
            'title' => 'Fiche véhicule',
            'product' => $product,
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function edit(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER, Auth::ROLE_ADMIN]);
        $product = Product::findActive((int) $id);
        if ($product === null) {
            $this->notFound();
            return;
        }
        $this->form($product, [], (int) $id);
    }

    public function update(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER, Auth::ROLE_ADMIN]);
        Csrf::verify();
        $product = Product::findActive((int) $id);
        if ($product === null) {
            $this->notFound();
            return;
        }
        $data = $this->input();
        if ($data['errors'] === []) {
            try {
                Product::update((int) $id, $data['values']);
                Audit::record('product.updated:' . (int) $id);
                Auth::flash('success', 'Véhicule mis à jour.');
                $this->redirect('/products/' . (int) $id);
                return;
            } catch (PDOException $exception) {
                if (!str_contains($exception->getMessage(), 'UNIQUE constraint failed: products.registration')) {
                    throw $exception;
                }
                $data['errors'][] = 'Cette immatriculation est déjà enregistrée.';
            }
        }
        $this->form($data['product'], $data['errors'], (int) $id);
    }

    public function delete(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER, Auth::ROLE_ADMIN]);
        Csrf::verify();
        if (Product::findActive((int) $id) === null) {
            $this->notFound();
            return;
        }
        if (Product::hasUpcomingOrActiveOrders((int) $id)) {
            Auth::flash('error', 'Ce véhicule ne peut pas être archivé : une location ou réservation confirmée est en cours.');
            $this->redirect('/products/' . (int) $id);
            return;
        }
        Product::archive((int) $id);
        Audit::record('product.archived:' . (int) $id);
        Auth::flash('success', 'Véhicule archivé.');
        $this->redirect('/products');
    }

    private function form(array $product = [], array $errors = [], ?int $id = null): void
    {
        $this->render('products/form', [
            'title' => $id === null ? 'Nouveau véhicule' : 'Modifier le véhicule',
            'product' => $product,
            'categories' => Category::all(),
            'errors' => $errors,
            'action' => $id === null ? '/products' : '/products/' . $id,
            'csrfToken' => Csrf::token(),
        ]);
    }

    private function input(): array
    {
        $product = [
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'registration' => strtoupper(trim((string) ($_POST['registration'] ?? ''))),
            'brand' => trim((string) ($_POST['brand'] ?? '')),
            'model' => trim((string) ($_POST['model'] ?? '')),
            'year' => trim((string) ($_POST['year'] ?? '')),
            'seats' => trim((string) ($_POST['seats'] ?? '')),
            'fuel_type' => trim((string) ($_POST['fuel_type'] ?? '')),
            'transmission' => (string) ($_POST['transmission'] ?? ''),
            'daily_price' => trim((string) ($_POST['daily_price'] ?? '')),
            'photo' => trim((string) ($_POST['photo'] ?? '')),
            'status' => (string) ($_POST['status'] ?? ''),
        ];
        $errors = [];
        $categoryIds = array_map(static fn (array $category): int => (int) $category['id'], Category::all());
        if (!in_array($product['category_id'], $categoryIds, true)) {
            $errors[] = 'Choisissez une catégorie existante.';
        }
        foreach (['registration', 'brand', 'model', 'fuel_type'] as $required) {
            if ($product[$required] === '' || mb_strlen($product[$required]) > 120) {
                $errors[] = 'Les champs immatriculation, marque, modèle et carburant sont obligatoires (120 caractères maximum).';
                break;
            }
        }
        if (filter_var($product['year'], FILTER_VALIDATE_INT) === false || (int) $product['year'] < 1900 || (int) $product['year'] > (int) date('Y') + 1) {
            $errors[] = 'L’année de fabrication est invalide.';
        }
        if (filter_var($product['seats'], FILTER_VALIDATE_INT) === false || (int) $product['seats'] < 1 || (int) $product['seats'] > 100) {
            $errors[] = 'Le nombre de places doit être compris entre 1 et 100.';
        }
        if (filter_var($product['daily_price'], FILTER_VALIDATE_INT) === false || (int) $product['daily_price'] < 1) {
            $errors[] = 'Le tarif journalier doit être un montant positif en ariary.';
        }
        if (!in_array($product['transmission'], ['manuelle', 'automatique'], true)) {
            $errors[] = 'Choisissez une boîte manuelle ou automatique.';
        }
        if (!in_array($product['status'], ['disponible', 'maintenance'], true)) {
            $errors[] = 'Choisissez un état valide.';
        }
        if ($product['photo'] !== '' && !preg_match('~^/img/[A-Za-z0-9._-]{1,200}$~', $product['photo'])) {
            $errors[] = 'La photo doit désigner un fichier local du dossier /img/.';
        }

        $values = $product;
        foreach (['year', 'seats', 'daily_price'] as $integer) {
            $values[$integer] = (int) $values[$integer];
        }
        $values['photo'] = $values['photo'] === '' ? null : $values['photo'];

        return ['product' => $product, 'values' => $values, 'errors' => $errors];
    }
}
