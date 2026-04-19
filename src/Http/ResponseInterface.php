<?php

namespace Framework\Http;

// interface voor HTTP responses (wat teruggestuurd wordt naar de browser)
interface ResponseInterface extends MessageInterface
{
    // HTTP status code ophalen (zoals 200, 404, etc.)
    public function getStatusCode(): int;

    // HTTP versie ophalen (zoals 1.0, 1.1, etc.)
    public function withStatusCode(int $code): static;

    // body ophalen
    public function getBody(): string;

    // nieuwe response met body
    public function withBody(string $body): static;
}