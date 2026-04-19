<?php

namespace Framework\Database;

// identity map voor het bijhouden van objecten die al in de database zijn geladen
class IdentityMap implements IdentityMapInterface
{
    private array $data = [];

    // check of een object met een bepaald id al in de map zit
    public function has(int $id): bool
    {
        return isset($this->data[$id]);
    }

    // check of een object al in de map zit (op basis van referentie)
    public function contains($object): bool
    {
        return in_array($object, $this->data, true);
    }

    // object ophalen op basis van id
    public function get(int $id): object
    {
        return $this->data[$id];
    }

    // object toevoegen aan de map
    public function add(int $id, $object): void
    {
        $this->data[$id] = $object;
    }

    // object verwijderen uit de map
    public function remove($object): void
    {
        foreach ($this->data as $id => $item) {
            if ($item === $object) {
                unset($this->data[$id]);
                return;
            }
        }
    }
}