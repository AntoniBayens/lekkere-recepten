<?php

namespace Framework\Http;

use InvalidArgumentException;
use Uri\Rfc3986\Uri;

// class die een HTTP request voorstelt
class Request implements RequestInterface
{
    private function __construct(
        private string $method,
        private Uri $uri,
        private array $serverParams = [],
        private array $cookieParams = [],
        private array $queryParams = [],
        private array $uploadedFiles = [],
        private ?array $parsedBody = null,
        private array $headers = [],
        private array $attributes = []
    ) {
    }

    // request maken op basis van de PHP superglobals
    public static function fromGlobals(): self
    {
        $headers = self::extractHeaders($_SERVER);

        return new self(
            $_SERVER['REQUEST_METHOD'] ?? 'GET',
            self::createUriFromGlobals($_SERVER),
            $_SERVER,
            $_COOKIE,
            $_GET,
            $_FILES,
            self::parseBody($_SERVER, $headers),
            $headers,
            []
        );
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getUri(): Uri
    {
        return $this->uri;
    }

    public function getServerParams(): array
    {
        return $this->serverParams;
    }

    public function getCookieParams(): array
    {
        return $this->cookieParams;
    }

    public function getQueryParams(): array
    {
        return $this->queryParams;
    }

    public function getUploadedFiles(): array
    {
        return $this->uploadedFiles;
    }

    public function getParsedBody(): ?array
    {
        return $this->parsedBody;
    }

    public function getAttributes(): array
    {
        return $this->attributes;
    }

    public function getAttribute(string $name, mixed $default = null): mixed
    {
        return $this->attributes[$name] ?? $default;
    }

    // nieuw request teruggeven met extra attribuut
    public function withAttribute(string $name, mixed $value): static
    {
        $newRequest = clone $this;
        $newRequest->attributes[$name] = $value;

        return $newRequest;
    }

    // nieuw request teruggeven zonder attribuut
    public function withoutAttribute(string $name): static
    {
        $newRequest = clone $this;
        unset($newRequest->attributes[$name]);

        return $newRequest;
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function hasHeader(string $name): bool
    {
        return $this->findHeaderKey($name) !== null;
    }

    public function getHeader(string $name): string
    {
        $key = $this->findHeaderKey($name);

        if ($key === null) {
            return '';
        }

        return $this->headers[$key];
    }

    // nieuw request teruggeven met aangepaste header
    public function withHeader(string $name, string $value): static
    {
        self::assertValidHeaderName($name);

        $newRequest = clone $this;
        $oldKey = $newRequest->findHeaderKey($name);

        if ($oldKey !== null) {
            unset($newRequest->headers[$oldKey]);
        }

        $newRequest->headers[$name] = $value;

        return $newRequest;
    }

    // nieuw request teruggeven zonder header
    public function withoutHeader(string $name): static
    {
        $newRequest = clone $this;
        $key = $newRequest->findHeaderKey($name);

        if ($key !== null) {
            unset($newRequest->headers[$key]);
        }

        return $newRequest;
    }

    // zoeken naar de echte key van een header
    private function findHeaderKey(string $name): ?string
    {
        foreach ($this->headers as $headerName => $value) {
            if (strcasecmp($headerName, $name) === 0) {
                return $headerName;
            }
        }

        return null;
    }

    // uri maken op basis van de server data
    private static function createUriFromGlobals(array $server): Uri
    {
        $scheme = 'http';

        if (!empty($server['HTTPS']) && $server['HTTPS'] !== 'off') {
            $scheme = 'https';
        }

        $host = $server['HTTP_HOST'] ?? $server['SERVER_NAME'] ?? 'localhost';
        $requestUri = $server['REQUEST_URI'] ?? '/';

        return Uri::parse($scheme . '://' . $host . $requestUri);
    }

    // headers uit $_SERVER halen
    private static function extractHeaders(array $server): array
    {
        $headers = [];

        foreach ($server as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $name = str_replace('_', '-', substr($key, 5));
                $name = self::normalizeHeaderName($name);
                $headers[$name] = (string) $value;
            }
        }

        if (isset($server['CONTENT_TYPE'])) {
            $headers['Content-Type'] = (string) $server['CONTENT_TYPE'];
        }

        if (isset($server['CONTENT_LENGTH'])) {
            $headers['Content-Length'] = (string) $server['CONTENT_LENGTH'];
        }

        if (isset($server['HTTP_AUTHORIZATION'])) {
            $headers['Authorization'] = (string) $server['HTTP_AUTHORIZATION'];
        }

        return $headers;
    }

    // body uitlezen
    private static function parseBody(array $server, array $headers): ?array
    {
        $method = strtoupper($server['REQUEST_METHOD'] ?? 'GET');

        if ($method === 'POST') {
            return $_POST;
        }

        $contentType = $headers['Content-Type'] ?? '';

        if (str_contains(strtolower($contentType), 'application/json')) {
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);

            if (is_array($data)) {
                return $data;
            }
        }

        return null;
    }

    // header naam netjes formatteren
    private static function normalizeHeaderName(string $name): string
    {
        $parts = explode('-', strtolower($name));
        $parts = array_map(fn(string $part) => ucfirst($part), $parts);

        return implode('-', $parts);
    }

    // simpele check op geldige header naam
    private static function assertValidHeaderName(string $name): void
    {
        if ($name === '') {
            throw new InvalidArgumentException('Header naam mag niet leeg zijn.');
        }
    }
}