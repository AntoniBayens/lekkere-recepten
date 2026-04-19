<?php

namespace Framework\Http;

// class voor HTTP responses (wat teruggaat naar de browser)
class Response implements ResponseInterface
{
    public function __construct(
        private int $statusCode = 200,
        private string $protocolVersion = '1.1',
        private array $headers = [],
        private string $body = ''
    ) {
    }

    // status code ophalen (bijv 200, 404)
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    // http versie ophalen
    public function getProtocolVersion(): string
    {
        return $this->protocolVersion;
    }

    // alle headers ophalen
    public function getHeaders(): array
    {
        return $this->headers;
    }

    // checken of header bestaat
    public function hasHeader(string $name): bool
    {
        foreach ($this->headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                return true;
            }
        }

        return false;
    }

    // header ophalen
    public function getHeader(string $name): string
    {
        foreach ($this->headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                return $value;
            }
        }

        return '';
    }

    // body ophalen
    public function getBody(): string
    {
        return $this->body;
    }

    // nieuwe response met andere status code
    public function withStatusCode(int $code): static
    {
        $newResponse = clone $this;
        $newResponse->statusCode = $code;

        return $newResponse;
    }

    // nieuwe response met andere http versie
    public function withProtocolVersion(string $version): static
    {
        $newResponse = clone $this;
        $newResponse->protocolVersion = $version;

        return $newResponse;
    }

    // header toevoegen/vervangen
    public function withHeader(string $name, string $value): static
    {
        $newResponse = clone $this;
        $newResponse->headers[$name] = $value;

        return $newResponse;
    }

    // header verwijderen
    public function withoutHeader(string $name): static
    {
        $newResponse = clone $this;

        foreach ($newResponse->headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                unset($newResponse->headers[$key]);
            }
        }

        return $newResponse;
    }

    // body aanpassen
    public function withBody(string $body): static
    {
        $newResponse = clone $this;
        $newResponse->body = $body;

        return $newResponse;
    }
}