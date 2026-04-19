<?php

namespace Framework\Kernel;

use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;

// handler die de middleware afhandelt en uiteindelijk de controller aanroept
class MiddlewareRequestHandler implements RequestHandlerInterface
{
    public function __construct(
        private array $middleware,
        private RequestHandlerInterface $finalHandler,
        private int $index = 0
    ) {
    }

    public function handle(RequestInterface $request): ResponseInterface
    {
        // als er geen middleware meer is, de controller aanroepen
        if (!isset($this->middleware[$this->index])) {
            return $this->finalHandler->handle($request);
        }

        // huidige middleware ophalen
        $current = $this->middleware[$this->index];

        // volgende handler maken
        $next = new self($this->middleware, $this->finalHandler, $this->index + 1);

        // huidige middleware uitvoeren
        return $current->process($request, $next);
    }
}