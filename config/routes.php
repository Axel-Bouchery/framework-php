<?php

declare(strict_types=1);

use App\Router;
use Controllers\ContactController;
use Controllers\HomeController;

$router->get('/', [HomeController::class, 'index']);

$router->get('/contacts', [ContactController::class, 'index']);
$router->get('/contacts/create', [ContactController::class, 'create']);
$router->post('/contacts', [ContactController::class, 'store']);
$router->get('/contacts/{id}', [ContactController::class, 'show']);
$router->post('/contacts/{id}/delete', [ContactController::class, 'delete']);
