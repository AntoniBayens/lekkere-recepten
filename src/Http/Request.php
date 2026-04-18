<?php

namespace Framework\Http;

use InvalidArgumentException;
use Uri\Rfc3986\Uri;

class Request implements RequestInterface
{
    private function __construct(
        private string $method,
        private Uri $uri,
        private array $serverParams = [],
        private array $cookieParams = [],
        private array $queryParams = [],
        private array $uploadedFiles = [],
        private null|array $parsedBody = null,
        private array $headers = [],
        private array $attributes = []
    ) {
    }

    public static function fromGlobals(): self
    {
        $headers = self::extractHeaders($_SERVER);

        return new self(
            method: $_SERVER['REQUEST_METHOD'] ?? 'GET',
            uri: self::createUriFromGlobals($_SERVER),
            serverParams: $_SERVER,
            cookieParams: $_COOKIE,
            queryParams: $_GET,
            uploadedFiles: $_FILES,
            parsedBody: self::parseBody($_SERVER, $headers),
            headers: $headers,
            attributes: []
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

    public function getParsedBody(): null|array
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

    public function withAttribute(string $name, mixed $value): static
    {
        $new = clone $this;
        $new->attributes[$name] = $value;
        return $new;
    }

    public function withoutAttribute(string $name): static
    {
        $new = clone $this;
        unset($new->attributes[$name]);
        return $new;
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

    public function withHeader(string $name, string $value): static
    {
        self::assertValidHeaderName($name);

        $new = clone $this;
        $existingKey = $new->findHeaderKey($name);

        if ($existingKey !== null) {
            unset($new->headers[$existingKey]);
        }

        $new->headers[$name] = $value;
        return $new;
    }

    public function withoutHeader(string $name): static
    {
        $new = clone $this;
        $key = $new->findHeaderKey($name);

        if ($key !== null) {
            unset($new->headers[$key]);
        }

        return $new;
    }

    private function findHeaderKey(string $name): ?string
    {
        foreach ($this->headers as $headerName => $_value) {
            if (strcasecmp($headerName, $name) === 0) {
                return $headerName;
            }
        }

        return null;
    }

    private static function createUriFromGlobals(array $server): Uri
    {
        $scheme = (!empty($server['HTTPS']) && $server['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $server['HTTP_HOST'] ?? $server['SERVER_NAME'] ?? 'localhost';
        $requestUri = $server['REQUEST_URI'] ?? '/';

        return Uri::parse($scheme . '://' . $host . $requestUri);
    }

    private static function extractHeaders(array $server): array
    {
        $headers = [];

        foreach ($server as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $headerName = str_replace('_', '-', substr($key, 5));
                $headerName = self::normalizeHeaderName($headerName);
                $headers[$headerName] = (string) $value;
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

    private static function parseBody(array $server, array $headers): null|array
    {
        $method = strtoupper($server['REQUEST_METHOD'] ?? 'GET');

        if ($method === 'POST') {
            return $_POST;
        }

        $contentType = $headers['Content-Type'] ?? '';

        if (str_contains(strtolower($contentType), 'application/json')) {
            $input = file_get_contents('php://input');
            $decoded = json_decode($input, true);

            return is_array($decoded) ? $decoded : null;
        }

        return null;
    }

    private static function normalizeHeaderName(string $name): string
    {
        $parts = explode('-', strtolower($name));
        $parts = array_map(static fn(string $part) => ucfirst($part), $parts);

        return implode('-', $parts);
    }

    private static function assertValidHeaderName(string $name): void
    {
        if ($name === '') {
            throw new InvalidArgumentException('Header name may not be empty.');
        }
    }
}