<?php

namespace Framework\Http;

use Uri\Rfc3986\Uri;

interface RequestInterface extends MessageInterface
{
    public function getMethod(): string;

    public function getUri(): Uri;

    public function getServerParams(): array;

    public function getCookieParams(): array;

    public function getQueryParams(): array;

    public function getUploadedFiles(): array;

    public function getParsedBody(): null|array;

    public function getAttributes(): array;

    public function getAttribute(string $name, mixed $default = null): mixed;

    public function withAttribute(string $name, mixed $value): static;

    public function withoutAttribute(string $name): static;
}