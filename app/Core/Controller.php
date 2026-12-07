<?php

declare(strict_types=1);

namespace App\Core;

use Flight;

/**
 * Contrôleur de base : tous les contrôleurs héritent de cette classe.
 * Le contrôleur reçoit la requête, appelle les modèles, puis choisit la vue.
 */
abstract class Controller
{
    /**
     * Affiche une vue à l'intérieur du gabarit principal.
     *
     * @param string $view  chemin de la vue, ex. "home/index"
     * @param array  $data  variables disponibles dans la vue
     */
    protected function render(string $view, array $data = []): void
    {
        $data['appName'] = Flight::get('config')['app']['name'];
        $data['tagline'] = Flight::get('config')['app']['tagline'];
        $data['currentUser'] = Auth::user();
        $data['flash'] = Auth::consumeFlash();

        Flight::render($view, $data, 'content');
        Flight::render('layouts/main', $data);
    }

    /** Redirige vers une autre adresse. */
    protected function redirect(string $url): void
    {
        Flight::redirect($url);
    }

    protected function notFound(): void
    {
        Flight::response()->status(404);
        $this->render('errors/404', ['title' => 'Page introuvable']);
    }
}
