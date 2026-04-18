<?php

namespace App\Database;

use App\Model\Recipe;
use Framework\Database\ConnectionInterface;
use Framework\Database\DataMapperInterface;
use Framework\Database\NotFoundException;

/**
 * @implements DataMapperInterface<Recipe>
 */
class RecipeDataMapper implements DataMapperInterface
{
    public function __construct(
        private ConnectionInterface $connection
    ) {
    }

    public function get(int $id): object
    {
        $rows = $this->connection->query(
            'SELECT id, title, description FROM recipes WHERE id = ?',
            $id
        );

        if (!$rows) {
            throw new NotFoundException("Recipe {$id} not found.");
        }

        return $this->mapRowToRecipe($rows[0]);
    }

    public function select(string $query, mixed ...$params): array
    {
        $rows = $this->connection->query($query, ...$params);

        return array_map(fn(array $row) => $this->mapRowToRecipe($row), $rows);
    }

    public function insert($object): void
    {
        $this->connection->execute(
            'INSERT INTO recipes (title, description) VALUES (?, ?)',
            $object->title,
            $object->description
        );

        $object->id = $this->connection->getLastInsertId();
    }

    public function update($object): void
    {
        $this->connection->execute(
            'UPDATE recipes SET title = ?, description = ? WHERE id = ?',
            $object->title,
            $object->description,
            $object->id
        );
    }

    public function delete($object): void
    {
        $this->connection->execute(
            'DELETE FROM recipes WHERE id = ?',
            $object->id
        );
    }

    private function mapRowToRecipe(array $row): Recipe
    {
        return new Recipe(
            (int) $row['id'],
            $row['title'],
            $row['description']
        );
    }
}