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
        private ?array $parsedBody = null,
        private array $headers = [],
        private array $attributes = []
    ) {
    }

    public static function fromGlobals(): self
    {
        $headers = self::extractHeaders($_SERVER);

        return new self(
            $_SERVER['REQUEST_METHOD'] ?? 'GET',
            self::createUriFromGlobals($_SERVER),
            $_SERVER,
            $_COOKIE,
            $_GET,
            self::normalizeUploadedFiles($_FILES),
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

    public function withAttribute(string $name, mixed $value): static
    {
        $newRequest = clone $this;
        $newRequest->attributes[$name] = $value;

        return $newRequest;
    }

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

    public function withoutHeader(string $name): static
    {
        $newRequest = clone $this;
        $key = $newRequest->findHeaderKey($name);

        if ($key !== null) {
            unset($newRequest->headers[$key]);
        }

        return $newRequest;
    }

    private function findHeaderKey(string $name): ?string
    {
        foreach ($this->headers as $headerName => $value) {
            if (strcasecmp($headerName, $name) === 0) {
                return $headerName;
            }
        }

        return null;
    }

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

    private static function parseBody(array $server, array $headers): ?array
    {
        $contentType = strtolower($headers['Content-Type'] ?? '');

        if (str_contains($contentType, 'application/json')) {
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);

            return is_array($data) ? $data : null;
        }

        $method = strtoupper($server['REQUEST_METHOD'] ?? 'GET');

        if ($method === 'POST') {
            return $_POST;
        }

        return null;
    }

    private static function normalizeHeaderName(string $name): string
    {
        return ucwords(strtolower($name), '-');
    }

    private static function assertValidHeaderName(string $name): void
    {
        if ($name === '') {
            throw new InvalidArgumentException('Header naam mag niet leeg zijn.');
        }
    }

    private static function normalizeUploadedFiles(array $files): array
    {
        $normalized = [];

        foreach ($files as $key => $file) {
            if (
                isset($file['tmp_name'], $file['size'], $file['error'], $file['name'], $file['type'])
                && !is_array($file['tmp_name'])
            ) {
                $normalized[$key] = new UploadedFile(
                    $file['tmp_name'],
                    $file['size'] !== null ? (int) $file['size'] : null,
                    (int) $file['error'],
                    $file['name'] !== '' ? (string) $file['name'] : null,
                    $file['type'] !== '' ? (string) $file['type'] : null
                );
            }
        }

        return $normalized;
    }
}