<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Audit;
use App\Models\User;
use Flight;
use PDOException;

final class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::user() !== null) {
            $this->redirect('/customers');
            return;
        }

        $this->render('auth/login', ['title' => 'Connexion', 'csrfToken' => Csrf::token()]);
    }

    public function authenticate(): void
    {
        Csrf::verify();
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $errors[] = 'Adresse e-mail ou mot de passe invalide.';
        } elseif (!Auth::attempt($email, $password)) {
            $errors[] = 'Adresse e-mail ou mot de passe incorrect.';
        }

        if ($errors !== []) {
            $this->render('auth/login', [
                'title' => 'Connexion',
                'csrfToken' => Csrf::token(),
                'errors' => $errors,
                'email' => $email,
            ]);
            return;
        }

        Audit::record('auth.login');
        Auth::flash('success', 'Connexion réussie.');
        $this->redirect('/customers');
    }

    public function register(): void
    {
        if (Auth::user() !== null) {
            $this->redirect('/customers');
            return;
        }

        $this->render('auth/register', ['title' => 'Inscription', 'csrfToken' => Csrf::token()]);
    }

    public function storeRegistration(): void
    {
        Csrf::verify();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];

        if ($name === '' || mb_strlen($name) > 120) {
            $errors[] = 'Le nom est obligatoire et ne doit pas dépasser 120 caractères.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 254) {
            $errors[] = 'Saisissez une adresse e-mail valide.';
        }
        if (mb_strlen($password, 'UTF-8') < 15) {
            $errors[] = 'Le mot de passe doit contenir au moins 15 caractères.';
        }

        if ($errors === []) {
            try {
                $role = Auth::register($name, $email, $password);
                Auth::attempt($email, $password);
                Audit::record('auth.registered');
                Auth::flash(
                    'success',
                    $role === Auth::ROLE_ADMIN
                        ? 'Compte administrateur créé. Vous êtes connecté.'
                        : 'Compte créé. Vous êtes connecté.'
                );
                $this->redirect('/customers');
                return;
            } catch (PDOException $exception) {
                if (str_contains($exception->getMessage(), 'UNIQUE constraint failed: users.email')) {
                    $errors[] = 'Cette adresse e-mail est déjà utilisée.';
                } else {
                    throw $exception;
                }
            }
        }

        $this->render('auth/register', [
            'title' => 'Inscription',
            'csrfToken' => Csrf::token(),
            'errors' => $errors,
            'name' => $name,
            'email' => $email,
        ]);
    }

    public function logout(): void
    {
        Csrf::verify();
        Audit::record('auth.logout');
        Auth::logout();
        Auth::flash('success', 'Vous êtes déconnecté.');
        $this->redirect('/login');
    }
}
