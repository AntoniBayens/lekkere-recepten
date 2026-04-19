<?php

namespace Framework\Http;

// simpele sessie class voor inloggen
class Session implements SessionInterface
{
    // zorgen dat de sessie is
    private function ensureStarted(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public function offsetExists(mixed $offset): bool
    {
        $this->ensureStarted();
        return isset($_SESSION[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        $this->ensureStarted();
        return $_SESSION[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->ensureStarted();
        $_SESSION[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        $this->ensureStarted();
        unset($_SESSION[$offset]);
    }

    // sessie leegemaken / uitloggen
    public function destroy(): void
    {
        $this->ensureStarted();

        $_SESSION = [];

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

        session_destroy();
    }
}