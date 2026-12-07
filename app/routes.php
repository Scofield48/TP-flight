<?php

declare(strict_types=1);

use App\Controllers\HomeController;

// Une adresse = une route = une méthode de contrôleur.
// Les routes des autres modules (auth, clients, voitures, locations...) seront ajoutées ici.

Flight::route('GET /', [HomeController::class, 'index']);
