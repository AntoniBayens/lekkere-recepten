<?php

namespace App\Model;

// model voor recepten
class Recipe
{
    public function __construct(
        public ?int $id,
        public string $title,
        public string $description,
        public ?string $imagePath = null
    ) {
    }
}