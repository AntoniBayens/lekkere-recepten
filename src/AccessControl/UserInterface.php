<?php

namespace Framework\AccessControl;

// interface voor een gebruiker (ingelogd of anoniem)
interface UserInterface
{
    // ophalen van de gebruikersnaam
    public function getUsername(): string;

    // ophalen van de wachtwoord hash
    public function getPasswordHash(): string;

    // rollen van de gebruiker (bijv. ROLE_USER, ROLE_ADMIN)
    public function getRoles(): array;

    // check of de gebruiker anoniem is (niet ingelogd)
    public function isAnonymous(): bool;
}