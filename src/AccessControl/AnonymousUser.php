<?php

namespace Framework\AccessControl;

// een eenvoudige implementatie van UserInterface voor gebruikers die niet zijn ingelogd
class AnonymousUser implements UserInterface
{
    public function getUsername(): string
    {
        return 'anonymous';
    }

    public function getPasswordHash(): string
    {
        return ''; // geen wachtwoord, want deze user kan niet inloggen
    }

    public function getRoles(): array
    {
        return ['ROLE_ANONYMOUS']; // kan alleen recepten bekijken, niet aanmaken
    }

    public function isAnonymous(): bool
    {
        return true;
    }
}