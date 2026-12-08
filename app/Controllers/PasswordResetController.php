<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Mailer;
use App\Models\PasswordReset;
use Flight;
use Throwable;

final class PasswordResetController extends Controller
{
    public function requestForm(): void
    {
        if (Auth::user() !== null) {
            $this->redirect(Auth::homePath());
            return;
        }
        $this->render('auth/forgot-password', [
            'title' => 'Mot de passe oublié',
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function send(): void
    {
        Csrf::verify();
        $email = trim((string) ($_POST['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->render('auth/forgot-password', [
                'title' => 'Mot de passe oublié',
                'csrfToken' => Csrf::token(),
                'email' => $email,
                'errors' => ['Saisissez une adresse e-mail valide.'],
            ]);
            return;
        }
        if (!Mailer::configured()) {
            $this->render('auth/forgot-password', [
                'title' => 'Mot de passe oublié',
                'csrfToken' => Csrf::token(),
                'errors' => ['Le service SMTP n’est pas configuré. Contactez l’administrateur.'],
            ]);
            return;
        }

        $request = PasswordReset::issue($email);
        if (isset($request['token'])) {
            try {
                Mailer::sendPasswordReset($request['email'], $request['name'], $request['token']);
            } catch (Throwable $exception) {
                PasswordReset::revoke($request['token']);
                error_log('Envoi du courriel de réinitialisation impossible : ' . $exception->getMessage());
                Auth::flash('success', 'Si un compte correspond à cette adresse, un lien de réinitialisation vient d’être envoyé.');
                $this->redirect('/login');
                return;
            }
        }

        Auth::flash('success', 'Si un compte correspond à cette adresse, un lien de réinitialisation vient d’être envoyé.');
        $this->redirect('/login');
    }

    public function resetForm(string $token): void
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token) || !PasswordReset::isValid($token)) {
            $this->render('auth/reset-password', [
                'title' => 'Réinitialisation',
                'invalidToken' => true,
                'csrfToken' => Csrf::token(),
            ]);
            return;
        }
        $this->render('auth/reset-password', [
            'title' => 'Nouveau mot de passe',
            'token' => $token,
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function reset(string $token): void
    {
        Csrf::verify();
        $password = (string) ($_POST['password'] ?? '');
        $confirmation = (string) ($_POST['password_confirmation'] ?? '');
        $errors = [];
        if (mb_strlen($password, 'UTF-8') < 15) {
            $errors[] = 'Le mot de passe doit contenir au moins 15 caractères.';
        }
        if ($password !== $confirmation) {
            $errors[] = 'La confirmation ne correspond pas au mot de passe.';
        }
        if (!preg_match('/^[a-f0-9]{64}$/', $token) || !PasswordReset::isValid($token)) {
            $errors[] = 'Ce lien est invalide, expiré ou déjà utilisé.';
        }
        if ($errors !== []) {
            $this->render('auth/reset-password', [
                'title' => 'Nouveau mot de passe',
                'token' => $token,
                'errors' => $errors,
                'csrfToken' => Csrf::token(),
            ]);
            return;
        }
        if (!PasswordReset::consume($token, $password)) {
            $this->render('auth/reset-password', [
                'title' => 'Nouveau mot de passe',
                'invalidToken' => true,
                'csrfToken' => Csrf::token(),
            ]);
            return;
        }
        Auth::flash('success', 'Mot de passe réinitialisé. Connectez-vous avec votre nouveau mot de passe.');
        $this->redirect('/login');
    }
}
