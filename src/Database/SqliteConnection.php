<?php

namespace Framework\Database;

use PDO;
use PDOException;
use RuntimeException;

// simpele sqlite database connectie
class SqliteConnection implements ConnectionInterface
{
    private PDO $pdo;

    public function __construct(string $file)
    {
        // pad naar database bestand
        $path = realpath($file) ?: $file;

        try {
            $this->pdo = new PDO("sqlite:$path");

            // errors als exceptions
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // resultaten als array
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Database connectie mislukt: ' . $e->getMessage(),
                0,
                $e
            );
        }
    }

    // query uitvoeren en resultaten teruggeven
    public function query(string $query, mixed ...$params): array
    {
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // query uitvoeren (insert, update, delete)
    public function execute(string $query, mixed ...$params): int
    {
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);

        return $stmt->rowCount();
    }

    // laatste id ophalen na insert
    public function getLastInsertId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }
}