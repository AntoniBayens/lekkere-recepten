<?php

namespace Framework\Http;

// interface voor HTTP berichten (requests en responses)
interface MessageInterface
{
    // headers ophalen
    public function getHeaders(): array;

    // check of header bestaat
    public function hasHeader(string $name): bool;

    // header ophalen
    public function getHeader(string $name): string;

    // header toevoegen
    public function withHeader(string $name, string $value): static;

    // header verwijderen
    public function withoutHeader(string $name): static;
}