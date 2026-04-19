<?php

namespace Framework\Database;

// interface voor databaseverbindingen
interface ConnectionInterface
{
    // query uitvoeren (bijvoorbeeld SELECT)
    public function query(string $query, mixed ...$params): array;

    // query uitvoeren (bijv. insert/update/delete)
    public function execute(string $query, mixed ...$params): int;

    // laatste id ophalen (na een insert)
    public function getLastInsertId(): int;
}