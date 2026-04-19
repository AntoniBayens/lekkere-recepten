<?php

namespace Framework\Database;

// interface om objecten op te slaan en op te halen uit de database
interface DataMapperInterface
{
    // één object ophalen op basis van id
    public function get(int $id): object;

    // meerdere objecten ophalen met een query
    public function select(string $query, mixed ...$params): array;

    // nieuw object opslaan in de database
    public function insert($object): void;

    // bestaand object updaten
    public function update($object): void;

    // object verwijderen uit de database
    public function delete($object): void;
}