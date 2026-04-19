<?php

namespace Framework\AccessControl;

use Framework\Http\RequestInterface;

// firewall die bepaalt of een gebruiker toegang heeft tot een pagina
class Firewall implements FirewallInterface
{
    public function accepts(RequestInterface $request, UserInterface $user): bool
    {
        $url = $request->getUri()->getPath();
        $roles = $user->getRoles();

        // alleen ingelogde users (user of admin)
        if (str_starts_with($url, '/create')) {
            return !$user->isAnonymous();
        }

        // alleen admin
        if (str_starts_with($url, '/edit') || str_starts_with($url, '/delete')) {
            return in_array('ROLE_ADMIN', $roles, true);
        }

        // alleen ingelogde gebruikers mogen logout
        if (str_starts_with($url, '/logout')) {
            return !$user->isAnonymous();
        }

        return true;
    }
}