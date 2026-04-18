<?php

namespace Framework\Database;

/**
 * @template T
 * @implements IdentityMapInterface<T>
 */
class IdentityMap implements IdentityMapInterface
{
    private array $data = [];

    public function has(int $id): bool
    {
        return isset($this->data[$id]);
    }

    public function contains($object): bool
    {
        return in_array($object, $this->data, true);
    }

    public function get(int $id): object
    {
        return $this->data[$id];
    }

    public function add(int $id, $object): void
    {
        $this->data[$id] = $object;
    }

    public function remove($object): void
    {
        foreach ($this->data as $id => $storedObject) {
            if ($storedObject === $object) {
                unset($this->data[$id]);
                return;
            }
        }
    }
}