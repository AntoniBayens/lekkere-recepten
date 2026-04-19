<?php

namespace Framework\AccessControl;

use Framework\Http\RequestInterface;
use Framework\Http\SessionInterface;

class Authentication implements AuthenticationInterface
{
    public function __construct(
        private UserProviderInterface $userProvider,
        private SessionInterface $session
    ) {
    }

    public function authenticate(RequestInterface $request): UserInterface
    {
        // eerst checken of er al een ingelogde user is in de session
        $username = $this->session['username'] ?? null;

        if (is_string($username) && $username !== '') {
            return $this->userProvider->get($username);
        }

        // login formulier verwerken
        $post = $request->getParsedBody() ?? [];
        $username = trim($post['username'] ?? '');
        $password = $post['password'] ?? '';

        if ($username === '' || $password === '') {
            return new AnonymousUser();
        }

        $user = $this->userProvider->get($username);

        if ($user->isAnonymous()) {
            return new AnonymousUser();
        }

        if (password_verify($password, $user->getPasswordHash())) {
            $this->session['username'] = $user->getUsername();
            return $user;
        }

        return new AnonymousUser();
    }
}