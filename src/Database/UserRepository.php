<?php

namespace App\Database;

use App\Model\User;
use Framework\AccessControl\AnonymousUser;
use Framework\AccessControl\UserInterface;
use Framework\AccessControl\UserProviderInterface;
use Framework\Database\ConnectionInterface;

// repository voor gebruikers
class UserRepository implements UserProviderInterface
{
    public function __construct(
        private ConnectionInterface $connection
    ) {
    }

    // gebruiker ophalen op basis van username
    public function get(string $username): UserInterface
    {
        $rows = $this->connection->query(
            'SELECT id, username, password_hash, roles FROM users WHERE username = ? LIMIT 1',
            $username
        );

        // niet gevonden dus een anonieme gebruiker teruggeven
        if (!$rows) {
            return new AnonymousUser();
        }

        $row = $rows[0];

        // in de database staan de rollen als een komma-gescheiden string, deze omzetten naar een array
        $roles = array_filter(
            array_map('trim', explode(',', $row['roles']))
        );

        return new User(
            (int) $row['id'],
            $row['username'],
            $row['password_hash'],
            $roles ?: ['ROLE_USER']
        );
    }

    // nieuwe gebruiker aanmaken en opslaan in de database
    public function create(string $username, string $plainPassword, string $roles = 'ROLE_USER'): User
    {
        // wachtwoord hashen voordat we het opslaan in de database
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

        $this->connection->execute(
            'INSERT INTO users (username, password_hash, roles) VALUES (?, ?, ?)',
            $username,
            $hash,
            $roles
        );

        return new User(
            $this->connection->getLastInsertId(),
            $username,
            $hash,
            array_filter(array_map('trim', explode(',', $roles)))
        );
    }
}