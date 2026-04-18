<?php

namespace App\Database;

use App\Model\User;
use Framework\AccessControl\AnonymousUser;
use Framework\AccessControl\UserInterface;
use Framework\AccessControl\UserProviderInterface;
use Framework\Database\ConnectionInterface;

class UserRepository implements UserProviderInterface
{
    public function __construct(
        private ConnectionInterface $connection
    ) {
    }

    public function get(string $username): UserInterface
    {
        $rows = $this->connection->query(
            'SELECT id, username, password_hash, roles FROM users WHERE username = ? LIMIT 1',
            $username
        );

        if (!$rows) {
            return new AnonymousUser();
        }

        $row = $rows[0];
        $roles = array_filter(array_map('trim', explode(',', $row['roles'])));

        return new User(
            (int) $row['id'],
            $row['username'],
            $row['password_hash'],
            $roles ?: ['ROLE_USER']
        );
    }

    public function create(string $username, string $plainPassword, string $roles = 'ROLE_USER'): User
    {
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