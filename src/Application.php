<?php

declare(strict_types=1);

namespace App;

class Application
{
    public function __construct(
        private Container $container,
        private Router $router
    ) {
    }

    public function getContainer(): Container
    {
        return $this->container;
    }

    public function getRouter(): Router
    {
        return $this->router;
    }

    public function handle(Request $request): Response
    {
        return $this->router->resolve($request);
    }

    public function run(?Request $request = null): void
    {
        $request = $request ?? Request::fromGlobals();
        $response = $this->handle($request);
        $response->send();
    }
}
