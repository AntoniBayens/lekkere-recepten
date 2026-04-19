<?php

namespace Framework\Http;

use InvalidArgumentException;
use RuntimeException;

// class voor geuploade bestanden
class UploadedFile implements UploadedFileInterface
{
    private bool $moved = false;

    public function __construct(
        private string $tmpName,
        private ?int $size,
        private int $error,
        private ?string $clientFilename,
        private ?string $clientMediaType
    ) {
    }

    // bestand verplaatsen
    public function moveTo(string $targetPath): void
    {
        if ($this->moved) {
            throw new RuntimeException('Bestand is al verplaatst.');
        }

        if ($targetPath === '') {
            throw new InvalidArgumentException('Pad mag niet leeg zijn.');
        }

        $directory = dirname($targetPath);

        // map maken als die nog niet bestaat
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        if (!is_uploaded_file($this->tmpName)) {
            throw new RuntimeException('Geen geldige upload.');
        }

        if (!move_uploaded_file($this->tmpName, $targetPath)) {
            throw new RuntimeException('Upload mislukt.');
        }

        $this->moved = true;
    }

    public function getSize(): ?int
    {
        return $this->size;
    }

    public function getError(): int
    {
        return $this->error;
    }

    public function getClientFilename(): ?string
    {
        return $this->clientFilename;
    }

    public function getClientMediaType(): ?string
    {
        return $this->clientMediaType;
    }
}