<?php

namespace Framework\AccessControl;

// interface voor autorisatie/ rechten van gebruikers
interface AuthorizationInterface
{
    // controleer of de gebruiker bepaalde rechten heeft
    public function isGranted(UserInterface $user, string $permission, mixed ...$parameters): bool;

    // gooi een AccessDeniedException als de gebruiker niet de juiste rechten heeft
    public function denyUnlessGranted(UserInterface $user, string $permission, mixed ...$parameters): void;
}