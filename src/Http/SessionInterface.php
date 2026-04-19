<?php

namespace Framework\Http;

// interface voor HTTP sessions (om gegevens op te slaan tussen verschillende pagina's)
interface SessionInterface extends \ArrayAccess
{
    // hele session verwijderen / uitloggen
    public function destroy(): void;
}