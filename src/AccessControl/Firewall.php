<?php

namespace Framework\AccessControl;

use Framework\Http\RequestInterface;

class Firewall implements FirewallInterface
{
    public function accepts(RequestInterface $request, UserInterface $user): bool
    {
        $path = $request->getUri()->getPath();

        if (str_starts_with($path, '/create') && $user->isAnonymous()) {
            return false;
        }

        if (str_starts_with($path, '/logout') && $user->isAnonymous()) {
            return false;
        }

        return true;
    }
}