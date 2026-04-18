<?php

namespace App\Model;

use Framework\AccessControl\UserInterface;

class User implements UserInterface
{
    /**
     * @param array<string> $roles
     */
    public function __construct(
        public ?int $id,
        private string $username,
        private string $passwordHash,
        private array $roles = ['ROLE_USER']
    ) {
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function isAnonymous(): bool
    {
        return false;
    }
}