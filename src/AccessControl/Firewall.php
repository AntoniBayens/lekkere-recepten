<?php

namespace Framework\AccessControl;

use Framework\Http\RequestInterface;

// firewall die bepaalt of een gebruiker toegang heeft tot een pagina
class Firewall implements FirewallInterface
{
    public function accepts(RequestInterface $request, UserInterface $user): bool
    {
        // url ophalen
        $url = $request->getUri()->getPath();

        // anonieme gebruikers mogen geen recepten aanmaken
        if (str_starts_with($url, '/create') && $user->isAnonymous()) {
            return false;
        }

        // anonieme gebruikers mogen niet bewerken
        if (str_starts_with($url, '/edit') && $user->isAnonymous()) {
            return false;
        }

        // anonieme gebruikers mogen niet verwijderen
        if (str_starts_with($url, '/delete') && $user->isAnonymous()) {
            return false;
        }

        // anonieme gebruikers kunnen niet uitloggen
        if (str_starts_with($url, '/logout') && $user->isAnonymous()) {
            return false;
        }

        // alle andere dingen mogen wel
        return true;
    }
}