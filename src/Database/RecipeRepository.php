<?php

namespace App\Database;

use App\Model\Recipe;
use Framework\Database\DataMapperInterface;
use Framework\Database\IdentityMapInterface;
use Framework\Database\NotFoundException;
use Framework\Database\RepositoryInterface;

/**
 * @implements RepositoryInterface<Recipe>
 */
class RecipeRepository implements RepositoryInterface
{
    public function __construct(
        private DataMapperInterface $dataMapper,
        private IdentityMapInterface $identityMap
    ) {
    }

    public function get(int $id): object
    {
        if ($this->identityMap->has($id)) {
            return $this->identityMap->get($id);
        }

        $recipe = $this->dataMapper->get($id);
        $this->identityMap->add($id, $recipe);

        return $recipe;
    }

    public function save(object $object): void
    {
        if ($object->id === null) {
            $this->dataMapper->insert($object);
            $this->identityMap->add($object->id, $object);
            return;
        }

        $this->dataMapper->update($object);

        if (!$this->identityMap->has($object->id)) {
            $this->identityMap->add($object->id, $object);
        }
    }

    public function remove($object): void
    {
        $this->dataMapper->delete($object);
        $this->identityMap->remove($object);
    }

    public function findAll(): array
    {
    $recipes = $this->dataMapper->select(
        'SELECT id, title, description FROM recipes ORDER BY id DESC'
    );

    foreach ($recipes as &$recipe) {
        if ($this->identityMap->has($recipe->id)) {
            $recipe = $this->identityMap->get($recipe->id);
        } else {
            $this->identityMap->add($recipe->id, $recipe);
        }
    }

    return $recipes;
    }
}