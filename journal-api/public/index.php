<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Charge l'autoloader Composer
require __DIR__.'/../vendor/autoload.php';

// Initialise l'application Laravel
$app = require_once __DIR__.'/../bootstrap/app.php';

/** @var Kernel $kernel */
$kernel = $app->make(Kernel::class);

// Capture la requête entrante
$request = Request::capture();

// Laravel traite la requête et renvoie la réponse
$response = $kernel->handle($request);

// Envoie la réponse au client (navigateur ou Postman)
$response->send();

// Termine proprement le cycle de requête
$kernel->terminate($request, $response);
