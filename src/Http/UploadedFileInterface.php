<?php

namespace Framework\Http;

/**
 * Interface voor geüploade bestanden (vergelijkbaar met PSR-7)
 */
interface UploadedFileInterface
{
    /**
     * Verplaats het bestand naar een nieuwe locatie
     */
    public function moveTo(string $targetPath): void;

    /**
     * Grootte van het bestand in bytes
     */
    public function getSize(): ?int;

    /**
     * Upload error code (zoals in $_FILES)
     */
    public function getError(): int;

    /**
     * Originele bestandsnaam van de client
     */
    public function getClientFilename(): ?string;

    /**
     * MIME type van het bestand
     */
    public function getClientMediaType(): ?string;
}