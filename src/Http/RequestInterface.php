<?php

namespace Framework\Http;

use Uri\Rfc3986\Uri;

// interface voor HTTP requests
interface RequestInterface extends MessageInterface
{
    // HTTP methode van het request (GET, POST)
    public function getMethod(): string;

    // de URL van het request
    public function getUri(): Uri;

    // server parameters ($_SERVER)
    public function getServerParams(): array;

    // cookies ($_COOKIE)
    public function getCookieParams(): array;

    // query parameters ($_GET)
    public function getQueryParams(): array;

    // geüploade bestanden ($_FILES)
    public function getUploadedFiles(): array;

    // de body van het request (voor POST)
    public function getParsedBody(): ?array;

    // alle attributes van het request
    public function getAttributes(): array;

    // één attribute ophalen
    public function getAttribute(string $name, mixed $default = null): mixed;

    // nieuw request teruggeven met toegevoegde attribute
    public function withAttribute(string $name, mixed $value): static;

    // nieuw request teruggeven zonder attribute
    public function withoutAttribute(string $name): static;
}