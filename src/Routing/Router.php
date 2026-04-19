<?php

namespace Framework\Routing;

use DomainException;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;

// router die bepaalt welke controller bij een URL hoort
class Router implements RouterInterface
{
    public function __construct(
        private array $routes
    ) {
    }

    public function route(RequestInterface $request): callable
    {
        // pad en methode ophalen (bijv. GET /recipe)
        $path = $request->getUri()->getPath();
        $method = strtoupper($request->getMethod());

        // door alle routes heen lopen
        foreach ($this->routes as $route) {

            // methode moet overeenkomen (GET, POST, etc.)
            if (strtoupper($route['method']) !== $method) {
                continue;
            }

            // checken of de URL matcht met de route
            if (preg_match($route['pattern'], $path, $matches)) {

                $handler = $route['handler'];

                // functie teruggeven die de controller aanroept
                return function (RequestInterface $request) use ($handler, $matches): ResponseInterface {

                    $newRequest = $request;

                    // parameters uit de URL toevoegen aan het request
                    foreach ($matches as $key => $value) {
                        if (!is_int($key)) {
                            $newRequest = $newRequest->withAttribute($key, $value);
                        }
                    }

                    // controller uitvoeren
                    return $handler($newRequest);
                };
            }
        }

        // geen route gevonden → fout
        throw new DomainException('Geen route gevonden.');
    }
}