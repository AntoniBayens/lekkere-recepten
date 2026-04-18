<?php

namespace Framework\Database;

use PDO;
use PDOException;
use RuntimeException;

class SqliteConnection implements ConnectionInterface
{
    private PDO $pdo;

    public function __construct(string $file)
    {
        $path = realpath($file) ?: $file;

        try {
            $this->pdo = new PDO("sqlite:$path");
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Database connectie mislukt: ' . $e->getMessage(),
                0,
                $e
            );
        }
    }

    public function query(string $query, mixed ...$params): array
    {
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function execute(string $query, mixed ...$params): int
    {
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);

        return $stmt->rowCount();
    }

    public function getLastInsertId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }
}