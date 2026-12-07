<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Audit;
use App\Models\User;

final class UserController extends Controller
{
    public function index(): void
    {
        Auth::requireRole([Auth::ROLE_ADMIN]);
        $this->render('users/index', [
            'title' => 'Gestion des utilisateurs',
            'users' => User::listForAdministration(),
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function updateRole(string $id): void
    {
        Auth::requireRole([Auth::ROLE_ADMIN]);
        Csrf::verify();
        $role = (string) ($_POST['role'] ?? '');
        if (!in_array($role, [Auth::ROLE_USER, Auth::ROLE_MANAGER, Auth::ROLE_ADMIN], true)) {
            Auth::flash('error', 'Rôle invalide.');
            $this->redirect('/users');
            return;
        }
        if ((int) $id === (int) Auth::user()['id']) {
            Auth::flash('error', 'Vous ne pouvez pas modifier votre propre rôle.');
            $this->redirect('/users');
            return;
        }
        if (User::find((int) $id) === null) {
            $this->notFound();
            return;
        }
        User::changeRole((int) $id, $role);
        Audit::record('user.role_changed:' . (int) $id);
        Auth::flash('success', 'Rôle mis à jour.');
        $this->redirect('/users');
    }
}
