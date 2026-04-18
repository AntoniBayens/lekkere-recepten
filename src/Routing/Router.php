<?php

namespace Framework\Routing;

use DomainException;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;

class Router implements RouterInterface
{
    public function __construct(
        private array $routes
    ) {
    }

    public function route(RequestInterface $request): callable
    {
        $path = $request->getUri()->getPath();
        $method = strtoupper($request->getMethod());

        foreach ($this->routes as $route) {
            if (strtoupper($route['method']) !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $path, $matches)) {
                $handler = $route['handler'];

                return function (RequestInterface $request) use ($handler, $matches): ResponseInterface {
                    $newRequest = $request;

                    foreach ($matches as $key => $value) {
                        if (!is_int($key)) {
                            $newRequest = $newRequest->withAttribute($key, $value);
                        }
                    }

                    return $handler($newRequest);
                };
            }
        }

        throw new DomainException('No route found.');
    }
}