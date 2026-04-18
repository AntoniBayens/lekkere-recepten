<?php

namespace Framework\Http;

class Response implements ResponseInterface
{
    public function __construct(
        private int $statusCode = 200,
        private string $protocolVersion = '1.1',
        private array $headers = [],
        private ?string $body = null
    ) {
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getProtocolVersion(): string
    {
        return $this->protocolVersion;
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function hasHeader(string $name): bool
    {
        foreach ($this->headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                return true;
            }
        }

        return false;
    }

    public function getHeader(string $name): string
    {
        foreach ($this->headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                return $value;
            }
        }

        return '';
    }

    public function getBody(): string
    {
        return $this->body ?? '';
    }

    public function withStatusCode(int $code): static
    {
        $new = clone $this;
        $new->statusCode = $code;
        return $new;
    }

    public function withProtocolVersion(string $version): static
    {
        $new = clone $this;
        $new->protocolVersion = $version;
        return $new;
    }

    public function withHeader(string $name, string $value): static
    {
        $new = clone $this;
        $new->headers[$name] = $value;
        return $new;
    }

    public function withoutHeader(string $name): static
    {
        $new = clone $this;

        foreach ($new->headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                unset($new->headers[$key]);
            }
        }

        return $new;
    }

    public function withBody(string $body): static
    {
        $new = clone $this;
        $new->body = $body;
        return $new;
    }
}