<?php

declare(strict_types=1);

// Point d'entrée unique : toutes les requêtes passent par ce fichier.
require dirname(__DIR__) . '/app/bootstrap.php';

Flight::start();
