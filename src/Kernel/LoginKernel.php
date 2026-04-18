<?php

namespace App\Kernel;

use Framework\AccessControl\UserInterface;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

class LoginKernel extends AbstractKernel
{
    public function __construct(TemplateEngineInterface $templateEngine)
    {
        parent::__construct($templateEngine);
    }

    public function handle(RequestInterface $request): ResponseInterface
    {
        $message = '';

        /** @var UserInterface $user */
        $user = $request->getAttribute('user');

        if ($request->getMethod() === 'POST') {
            if (!$user->isAnonymous()) {
                $message = 'Succesvol ingelogd als ' . $user->getUsername();
            } else {
                $message = 'Onjuiste gebruikersnaam of wachtwoord.';
            }
        }

        return $this->renderPage('login.php', [
            'title' => 'Inloggen',
            'message' => $message,
        ], 'Inloggen');
    }
}