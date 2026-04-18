<?php

namespace Framework\Database;

interface ConnectionInterface
{
    public function query(string $query, mixed ...$params): array;

    public function execute(string $query, mixed ...$params): int;

    public function getLastInsertId(): int;
}