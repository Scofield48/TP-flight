<?php

declare(strict_types=1);

namespace App\Core;

use Flight;
use PHPMailer\PHPMailer\PHPMailer;

final class Mailer
{
    public static function configured(): bool
    {
        $config = Flight::get('config');
        $port = $config['mail']['port'];
        $baseUrl = parse_url($config['app']['url']);
        return $config['mail']['host'] !== ''
            && filter_var($config['mail']['from_address'], FILTER_VALIDATE_EMAIL) !== false
            && $port >= 1 && $port <= 65535
            && in_array($config['mail']['encryption'], ['', 'tls', 'ssl'], true)
            && filter_var($config['app']['url'], FILTER_VALIDATE_URL) !== false
            && is_array($baseUrl) && in_array($baseUrl['scheme'] ?? '', ['http', 'https'], true);
    }

    public static function sendPasswordReset(string $email, string $name, string $token): void
    {
        if (!self::configured()) {
            throw new \RuntimeException('Configuration SMTP incomplète.');
        }
        $config = Flight::get('config');
        $url = rtrim($config['app']['url'], '/') . '/reset-password/' . rawurlencode($token);
        $mailer = new PHPMailer(true);
        $mailer->isSMTP();
        $mailer->Host = $config['mail']['host'];
        $mailer->Port = $config['mail']['port'];
        $mailer->SMTPAuth = $config['mail']['username'] !== '';
        $mailer->Username = $config['mail']['username'];
        $mailer->Password = $config['mail']['password'];
        $mailer->Timeout = 10;
        $mailer->CharSet = PHPMailer::CHARSET_UTF8;
        $mailer->SMTPSecure = match ($config['mail']['encryption']) {
            'ssl' => PHPMailer::ENCRYPTION_SMTPS,
            'tls' => PHPMailer::ENCRYPTION_STARTTLS,
            default => '',
        };
        $mailer->setFrom($config['mail']['from_address'], $config['mail']['from_name']);
        $mailer->addAddress($email, $name);
        $mailer->isHTML(true);
        $mailer->Subject = 'Réinitialisation de votre mot de passe RMC';
        $safeName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeUrl = htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $mailer->Body = '<p>Bonjour ' . $safeName . ',</p><p>Une demande de réinitialisation a été faite pour votre compte RMC.</p>'
            . '<p><a href="' . $safeUrl . '">Choisir un nouveau mot de passe</a></p>'
            . '<p>Ce lien expire dans une heure et ne peut être utilisé qu’une seule fois. Si vous n’êtes pas à l’origine de cette demande, ignorez ce message.</p>';
        $mailer->AltBody = "Bonjour {$name},\n\nRéinitialisez votre mot de passe RMC : {$url}\n\nCe lien expire dans une heure et ne peut être utilisé qu'une seule fois.";
        $mailer->send();
    }
}
