<?php

namespace App\Database;

use App\Model\Recipe;
use Framework\Database\ConnectionInterface;
use Framework\Database\DataMapperInterface;
use Framework\Database\NotFoundException;

// data mapper voor recepten
class RecipeDataMapper implements DataMapperInterface
{
    public function __construct(
        private ConnectionInterface $connection
    ) {
    }

    // één recipe ophalen op basis van id
    public function get(int $id): object
    {
        $rows = $this->connection->query(
            'SELECT id, title, description, image_path FROM recipes WHERE id = ?',
            $id
        );

        if (!$rows) {
            throw new NotFoundException('Recipe niet gevonden.');
        }

        return $this->mapRowToRecipe($rows[0]);
    }

    // meerdere recepten ophalen op basis van een query
    public function select(string $query, mixed ...$params): array
    {
        $rows = $this->connection->query($query, ...$params);

        $recipes = [];

        foreach ($rows as $row) {
            $recipes[] = $this->mapRowToRecipe($row);
        }

        return $recipes;
    }

    // nieuw recipe opslaan in de database
    public function insert($object): void
    {
        $this->connection->execute(
            'INSERT INTO recipes (title, description, image_path) VALUES (?, ?, ?)',
            $object->title,
            $object->description,
            $object->imagePath
        );

        $object->id = $this->connection->getLastInsertId();
    }

    // een recipe bijwerken
    public function update($object): void
    {
        $this->connection->execute(
            'UPDATE recipes SET title = ?, description = ?, image_path = ? WHERE id = ?',
            $object->title,
            $object->description,
            $object->imagePath,
            $object->id
        );
    }

    // een recipe verwijderen
    public function delete($object): void
    {
        $this->connection->execute(
            'DELETE FROM recipes WHERE id = ?',
            $object->id
        );
    }

    // database rij omzetten naar Recipe object
    private function mapRowToRecipe(array $row): Recipe
    {
        return new Recipe(
            (int) $row['id'],
            $row['title'],
            $row['description'],
            $row['image_path'] ?? null
        );
    }
}