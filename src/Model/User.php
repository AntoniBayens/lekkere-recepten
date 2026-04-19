<?php

namespace App\Model;

use Framework\AccessControl\UserInterface;

// model voor gebruikers
class User implements UserInterface
{
    public function __construct(
        public ?int $id,
        private string $username,
        private string $passwordHash,
        private array $roles = ['ROLE_USER']
    ) {
    }

    // gebruikersnaam ophalen
    public function getUsername(): string
    {
        return $this->username;
    }

    // wachtwoord hash ophalen
    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    // rollen van de gebruiker ophalen
    public function getRoles(): array
    {
        return $this->roles;
    }

    // als een gebruiker is ingelogd, is deze niet anoniem
    public function isAnonymous(): bool
    {
        return false;
    }
}