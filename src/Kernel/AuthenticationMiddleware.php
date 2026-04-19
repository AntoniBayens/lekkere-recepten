<?php

namespace Framework\Kernel;

use Framework\AccessControl\AuthenticationInterface;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;

// middleware voor inloggen (bepaalt welke gebruiker actief is)
class AuthenticationMiddleware implements MiddlewareInterface
{
    public function __construct(
        private AuthenticationInterface $authentication
    ) {
    }

    public function process(RequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        // proberen in te loggen
        $user = $this->authentication->authenticate($request);

        // gebruiken toevoegen aan request
        $request = $request->withAttribute('user', $user);

        // volgende middleware of controller aanroepen
        return $handler->handle($request);
    }
}