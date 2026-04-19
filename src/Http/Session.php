<?php

namespace Framework\Http;

// class voor HTTP session (om gegevens op te slaan tussen pagina's, zoals ingelogde gebruiker)
class Session implements SessionInterface
{
    public function __construct()
    {
        // session starten als die nog niet gestart is
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    // controleren of er een key bestaat in de session
    public function offsetExists(mixed $offset): bool
    {
        return isset($_SESSION[$offset]);
    }

    // key ophalen uit de session
    public function offsetGet(mixed $offset): mixed
    {
        return $_SESSION[$offset] ?? null;
    }

    // key opslaan in de session
    public function offsetSet(mixed $offset, mixed $value): void
    {
        $_SESSION[$offset] = $value;
    }

    // key verwijderen uit de session
    public function offsetUnset(mixed $offset): void
    {
        unset($_SESSION[$offset]);
    }

    // hele session verwijderen / uitloggen
    public function destroy(): void
    {
        // sessie starten als die nog niet gestart is
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // alle sessie data verwijderen
        $_SESSION = [];

        // cookie verwijderen
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 3600,
                $params['path'],
                $params['domain'] ?? '',
                $params['secure'] ?? false,
                $params['httponly'] ?? true
            );
        }

        // sessie stoppen
        session_destroy();
    }
}