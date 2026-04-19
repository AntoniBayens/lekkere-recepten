<?php

namespace Framework\AccessControl;

use Framework\Http\RequestInterface;

// interface voor de firewall (checken of een gebruiker toegang heeft tot een pagina)
interface FirewallInterface
{
    // deze methode controleert of de gebruiker toegang heeft tot de pagina
    public function accepts(RequestInterface $request, UserInterface $user): bool;
}