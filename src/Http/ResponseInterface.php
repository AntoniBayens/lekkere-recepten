<?php

namespace Framework\Http;

// interface voor een HTTP response
interface ResponseInterface extends MessageInterface
{
    // status code (bijv 200, 404)
    public function getStatusCode(): int;
    public function withStatusCode(int $code): static;

    // http versie
    public function getProtocolVersion(): string;
    public function withProtocolVersion(string $version): static;

    // inhoud van de response
    public function getBody(): string;
    public function withBody(string $body): static;
}