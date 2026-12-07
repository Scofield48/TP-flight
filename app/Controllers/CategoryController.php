<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Audit;
use App\Models\Category;
use Flight;
use PDOException;

final class CategoryController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $this->render('categories/index', [
            'title' => 'Catégories',
            'categories' => Category::listWithCounts(),
            'csrfToken' => Csrf::token(),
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
        [$name, $description, $errors] = $this->input();
        if ($errors === []) {
            try {
                $id = Category::create($name, $description === '' ? null : $description);
                Audit::record('category.created:' . $id);
                Auth::flash('success', 'Catégorie créée.');
                $this->redirect('/categories');
                return;
            } catch (PDOException $exception) {
                if (!str_contains($exception->getMessage(), 'UNIQUE constraint failed: categories.name')) {
                    throw $exception;
                }
                $errors[] = 'Cette catégorie existe déjà.';
            }
        }
        $this->form($name, $description, $errors);
    }

    public function edit(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER, Auth::ROLE_ADMIN]);
        $category = Category::find((int) $id);
        if ($category === null) {
            $this->notFound();
            return;
        }
        $this->form($category['name'], $category['description'] ?? '', [], (int) $id);
    }

    public function update(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER, Auth::ROLE_ADMIN]);
        Csrf::verify();
        $category = Category::find((int) $id);
        if ($category === null) {
            $this->notFound();
            return;
        }
        [$name, $description, $errors] = $this->input();
        if ($errors === []) {
            try {
                Category::update((int) $id, $name, $description === '' ? null : $description);
                Audit::record('category.updated:' . (int) $id);
                Auth::flash('success', 'Catégorie mise à jour.');
                $this->redirect('/categories');
                return;
            } catch (PDOException $exception) {
                if (!str_contains($exception->getMessage(), 'UNIQUE constraint failed: categories.name')) {
                    throw $exception;
                }
                $errors[] = 'Cette catégorie existe déjà.';
            }
        }
        $this->form($name, $description, $errors, (int) $id);
    }

    public function delete(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER, Auth::ROLE_ADMIN]);
        Csrf::verify();
        $category = Category::find((int) $id);
        if ($category === null) {
            $this->notFound();
            return;
        }
        if (Category::vehicleCount((int) $id) > 0) {
            Auth::flash('error', 'Impossible de supprimer une catégorie qui contient des véhicules.');
            $this->redirect('/categories');
            return;
        }
        Category::delete((int) $id);
        Audit::record('category.deleted:' . (int) $id);
        Auth::flash('success', 'Catégorie supprimée.');
        $this->redirect('/categories');
    }

    private function form(string $name = '', string $description = '', array $errors = [], ?int $id = null): void
    {
        $this->render('categories/form', [
            'title' => $id === null ? 'Nouvelle catégorie' : 'Modifier une catégorie',
            'name' => $name,
            'description' => $description,
            'errors' => $errors,
            'action' => $id === null ? '/categories' : '/categories/' . $id,
            'csrfToken' => Csrf::token(),
        ]);
    }

    private function input(): array
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) {
            $errors[] = 'Le nom est obligatoire et ne doit pas dépasser 100 caractères.';
        }
        if (mb_strlen($description) > 1000) {
            $errors[] = 'La description ne doit pas dépasser 1 000 caractères.';
        }

        return [$name, $description, $errors];
    }
}
