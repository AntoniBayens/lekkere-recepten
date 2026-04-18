<?php

namespace Framework\Http;

interface ResponseInterface extends MessageInterface
{
    public function getStatusCode(): int;

    public function withStatusCode(int $code): static;

    public function getBody(): string;

    public function withBody(string $body): static;
}