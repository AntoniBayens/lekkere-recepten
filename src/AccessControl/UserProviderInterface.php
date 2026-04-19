<?php

namespace Framework\AccessControl;

// interface voor het ophalen van gebruikers
interface UserProviderInterface
{
    // ophalen van een gebruiker op basis van de gebruikersnaam
    public function get(string $username): UserInterface;
}