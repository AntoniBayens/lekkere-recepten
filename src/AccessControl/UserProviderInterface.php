<?php

namespace Framework\AccessControl;

/**
 * A service which can find users by their username.
 */
interface UserProviderInterface
{
    public function get(string $username): UserInterface;
}