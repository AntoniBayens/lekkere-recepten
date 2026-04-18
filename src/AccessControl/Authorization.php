<?php

namespace Framework\AccessControl;

class Authorization implements AuthorizationInterface
{
    public function isGranted(UserInterface $user, string $permission, mixed ...$parameters): bool
    {
        $roles = $user->getRoles();

        return match ($permission) {
            'RECIPE_CREATE' => in_array('ROLE_USER', $roles, true) || in_array('ROLE_ADMIN', $roles, true),
            'ADMIN' => in_array('ROLE_ADMIN', $roles, true),
            default => false,
        };
    }

    public function denyUnlessGranted(UserInterface $user, string $permission, mixed ...$parameters): void
    {
        if (!$this->isGranted($user, $permission, ...$parameters)) {
            throw new AccessDeniedException('Access denied.');
        }
    }
}