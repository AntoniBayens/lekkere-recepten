<?php

namespace Framework\Database;

// interface voor database connectie
interface ConnectionInterface
{
    // query uitvoeren en resultaten teruggeven
    public function query(string $query, mixed ...$params): array;

    // query uitvoeren (bijv. insert/update/delete)
    public function execute(string $query, mixed ...$params): int;

    // laatste id ophalen na een insert
    public function getLastInsertId(): int;
}