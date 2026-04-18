<?php

namespace Framework\Http;

interface SessionInterface extends \ArrayAccess
{
    /**
     * Destroy the session, its cookie and its contents.
     */
    public function destroy(): void;
}