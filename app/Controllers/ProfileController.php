<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Audit;
use App\Models\User;
use PDOException;

final class ProfileController extends Controller
{
    public function index(): void
    {
        Auth::requireRole([Auth::ROLE_USER]);
        $this->render('profile/index', [
            'title' => 'Mon profil',
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function update(): void
    {
        Auth::requireRole([Auth::ROLE_USER]);
        Csrf::verify();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $errors = [];
        if ($name === '' || mb_strlen($name) > 120) {
            $errors[] = 'Le nom est obligatoire et ne doit pas dépasser 120 caractères.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 254) {
            $errors[] = 'Saisissez une adresse e-mail valide.';
        }
        if ($errors === []) {
            try {
                User::updateProfile((int) Auth::user()['id'], $name, $email);
                Audit::record('profile.updated');
                $_SESSION['user']['name'] = $name;
                $_SESSION['user']['email'] = strtolower($email);
                Auth::flash('success', 'Profil mis à jour.');
                $this->redirect('/profile');
                return;
            } catch (PDOException $exception) {
                if (!str_contains($exception->getMessage(), 'UNIQUE constraint failed: users.email')) {
                    throw $exception;
                }
                $errors[] = 'Cette adresse e-mail est déjà utilisée.';
            }
        }
        $this->render('profile/index', [
            'title' => 'Mon profil',
            'errors' => $errors,
            'formName' => $name,
            'formEmail' => $email,
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function updatePassword(): void
    {
        Auth::requireRole([Auth::ROLE_USER]);
        Csrf::verify();
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirmation = (string) ($_POST['new_password_confirmation'] ?? '');
        $errors = [];
        if ($current === '') {
            $errors[] = 'Saisissez votre mot de passe actuel.';
        }
        if (mb_strlen($new, 'UTF-8') < 15) {
            $errors[] = 'Le nouveau mot de passe doit contenir au moins 15 caractères.';
        }
        if ($new !== $confirmation) {
            $errors[] = 'La confirmation ne correspond pas au nouveau mot de passe.';
        }
        $version = false;
        if ($errors === []) {
            $version = User::changePassword((int) Auth::user()['id'], $current, $new);
            if ($version === false) {
                $errors[] = 'Le mot de passe actuel est incorrect.';
            } else {
                Audit::record('profile.password_changed');
                $_SESSION['user']['auth_version'] = $version;
            }
        }
        if ($errors !== []) {
            $this->render('profile/index', [
                'title' => 'Mon profil',
                'passwordErrors' => $errors,
                'csrfToken' => Csrf::token(),
            ]);
            return;
        }
        Auth::flash('success', 'Mot de passe modifié.');
        $this->redirect('/profile');
    }
}
