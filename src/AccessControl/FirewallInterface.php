<?php

namespace Framework\AccessControl;

use Framework\Http\RequestInterface;

interface FirewallInterface
{
    public function accepts(RequestInterface $request, UserInterface $user): bool;
}