<?php

namespace App\Database;

use Framework\Database\DataMapperInterface;
use Framework\Database\IdentityMapInterface;
use Framework\Database\RepositoryInterface;

// repository voor recepten
class RecipeRepository implements RepositoryInterface
{
    public function __construct(
        private DataMapperInterface $dataMapper,
        private IdentityMapInterface $identityMap
    ) {
    }

    // één recipe ophalen op basis van id
    public function get(int $id): object
    {
        if ($this->identityMap->has($id)) {
            return $this->identityMap->get($id);
        }

        $recipe = $this->dataMapper->get($id);
        $this->identityMap->add($id, $recipe);

        return $recipe;
    }

    // recipe opslaan (nieuw of bestaand)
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

    // recipe verwijderen
    public function remove($object): void
    {
        $this->dataMapper->delete($object);
        $this->identityMap->remove($object);
    }

    // alle recipes ophalen
    public function findAll(): array
    {
        $recipes = $this->dataMapper->select(
            'SELECT id, title, description, image_path FROM recipes ORDER BY id DESC'
        );

        $result = [];

        foreach ($recipes as $recipe) {
            if ($this->identityMap->has($recipe->id)) {
                $result[] = $this->identityMap->get($recipe->id);
            } else {
                $this->identityMap->add($recipe->id, $recipe);
                $result[] = $recipe;
        }
    }

    return $result;
}
}