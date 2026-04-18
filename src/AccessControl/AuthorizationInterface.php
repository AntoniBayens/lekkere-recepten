<?php

namespace Framework\AccessControl;

/**
 * A service that can authorize access to permissions to certain users.
 */
interface AuthorizationInterface
{
    public function isGranted(UserInterface $user, string $permission, mixed ...$parameters): bool;

    public function denyUnlessGranted(UserInterface $user, string $permission, mixed ...$parameters): void;
}