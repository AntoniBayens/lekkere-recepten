<?php

namespace Framework\AccessControl;

use Framework\Http\RequestInterface;

/**
 * A service that can authenticate a user based on information in the current request.
 */
interface AuthenticationInterface
{
    public function authenticate(RequestInterface $request): UserInterface;
}