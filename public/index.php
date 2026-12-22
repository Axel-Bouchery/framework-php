<?php

declare(strict_types=1);

use App\Application;
use App\Container;
use App\Router;
use App\View;
use Controllers\ContactController;
use Controllers\HomeController;
use Models\ContactRepository;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$container = new Container();

$container->set(View::class, static function (): View {
    return new View(dirname(__DIR__) . '/views');
});

$container->set(ContactRepository::class, static function (): ContactRepository {
    $seedData = require dirname(__DIR__) . '/config/contacts.php';

    return new ContactRepository(dirname(__DIR__) . '/data/contacts.json', $seedData);
});

$container->set(HomeController::class, static function (Container $c): HomeController {
    return new HomeController(
        $c->get(View::class),
        $c->get(ContactRepository::class)
    );
});

$container->set(ContactController::class, static function (Container $c): ContactController {
    return new ContactController(
        $c->get(View::class),
        $c->get(ContactRepository::class)
    );
});

$router = new Router($container);

require_once dirname(__DIR__) . '/config/routes.php';

$app = new Application($container, $router);
$app->run();
