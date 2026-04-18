<?php

namespace Framework\Kernel;

use Framework\AccessControl\AuthenticationInterface;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;

class AuthenticationMiddleware implements MiddlewareInterface
{
    public function __construct(
        private AuthenticationInterface $authentication
    ) {
    }

    public function process(RequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $user = $this->authentication->authenticate($request);
        $request = $request->withAttribute('user', $user);

        return $handler->handle($request);
    }
}