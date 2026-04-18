<?php

namespace Framework\Kernel;

use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;

class MiddlewareRequestHandler implements RequestHandlerInterface
{
    /**
     * @param array<MiddlewareInterface> $middleware
     */
    public function __construct(
        private array $middleware,
        private RequestHandlerInterface $finalHandler,
        private int $index = 0
    ) {
    }

    public function handle(RequestInterface $request): ResponseInterface
    {
        if (!isset($this->middleware[$this->index])) {
            return $this->finalHandler->handle($request);
        }

        $current = $this->middleware[$this->index];
        $next = new self($this->middleware, $this->finalHandler, $this->index + 1);

        return $current->process($request, $next);
    }
}