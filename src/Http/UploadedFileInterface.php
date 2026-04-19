<?php

namespace Framework\Http;

// interface voor geüploade bestanden
interface UploadedFileInterface
{
    // bestand verplaatsen
    public function moveTo(string $targetPath): void;

    // grootte van het bestand
    public function getSize(): ?int;

    // error code van de upload
    public function getError(): int;

    // originele naam van het bestand 
    public function getClientFilename(): ?string;

    // type van het bestand
    public function getClientMediaType(): ?string;
}