<?php

namespace Framework\Http;

interface MessageInterface
{
    public function getHeaders(): array;

    public function hasHeader(string $name): bool;

    public function getHeader(string $name): string;

    public function withHeader(string $name, string $value): static;

    public function withoutHeader(string $name): static;
}