<?php

namespace Framework\Database;

// interface voor een repository (tussenlaag tussen database en applicatie)
interface RepositoryInterface
{
    // één object ophalen op basis van het id
    public function get(int $id): object;

    // object opslaan
    public function save(object $object): void;

    // object verwijderen
    public function remove($object): void;
}