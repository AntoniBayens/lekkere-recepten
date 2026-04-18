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
        $usernameFromSession = $this->session['username'] ?? null;

        if (is_string($usernameFromSession) && $usernameFromSession !== '') {
            return $this->userProvider->get($usernameFromSession);
        }

        $post = $request->getParsedBody() ?? [];
        $username = trim($post['username'] ?? '');
        $password = $post['password'] ?? '';

        if ($username === '' || $password === '') {
            return new AnonymousUser();
        }

        $user = $this->userProvider->get($username);

        if ($user->isAnonymous()) {
            return $user;
        }

        if (password_verify($password, $user->getPasswordHash())) {
            $this->session['username'] = $user->getUsername();
            return $user;
        }

        return new AnonymousUser();
    }
}