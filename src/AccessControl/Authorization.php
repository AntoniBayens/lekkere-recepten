<?php

namespace Framework\AccessControl;

// class controleer wat een gebruiker mag doen
class Authorization implements AuthorizationInterface
{
    public function isGranted(UserInterface $user, string $permission, mixed ...$parameters): bool
    {
        $roles = $user->getRoles();

        // ingelogde gebruikers (users en admin) mogen recepten aanmaken
        if ($permission === 'RECIPE_CREATE') {
            return in_array('ROLE_USER', $roles) || in_array('ROLE_ADMIN', $roles);
        }

        // admin mag recepten editen
        if ($permission === 'RECIPE_EDIT') {
            return in_array('ROLE_ADMIN', $roles);
        }

        // admin mag recepten verwijderen
        if ($permission === 'RECIPE_DELETE') {
            return in_array('ROLE_ADMIN', $roles);
        }

        // geen toegang
        return false;
    }

    public function denyUnlessGranted(UserInterface $user, string $permission, mixed ...$parameters): void
    {
        // als gebruiker niet de juiste rechten heeft Exception gooien
        if (!$this->isGranted($user, $permission, ...$parameters)) {
            throw new AccessDeniedException('Geen toegang.');
        }
    }
}