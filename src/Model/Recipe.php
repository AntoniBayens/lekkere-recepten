<?php

namespace App\Model;

class Recipe
{
    public function __construct(
        public ?int $id,
        public string $title,
        public string $description
    ) {
    }
}