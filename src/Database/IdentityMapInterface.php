<?php

namespace Framework\Database;

// interface voor een identity map (opslaan van objecten op basis van id)
interface IdentityMapInterface
{
    // check of er al een object met dit id bestaat
    public function has(int $id): bool;

    // check of een object al in de map zit
    public function contains($object): bool;

    // object ophalen op basis van id
    public function get(int $id): object;

    // object toevoegen aan de map
    public function add(int $id, $object): void;

    // object verwijderen uit de map
    public function remove($object): void;
}