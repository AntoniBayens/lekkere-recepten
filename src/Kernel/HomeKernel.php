<?php

namespace App\Kernel;

use Framework\AccessControl\UserInterface;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

class HomeKernel extends AbstractKernel
{
    public function __construct(TemplateEngineInterface $templateEngine)
    {
        parent::__construct($templateEngine);
    }

    public function handle(RequestInterface $request): ResponseInterface
    {
        /** @var UserInterface $user */
        $user = $request->getAttribute('user');

        $message = $user->isAnonymous()
            ? 'Welkom op de homepage. Je bent niet ingelogd.'
            : 'Welkom op de homepage. Je bent ingelogd als ' . $user->getUsername() . '.';

        return $this->renderPage('home.php', [
            'title' => 'Lekkere Recepten',
            'message' => $message,
            'user' => $user,
        ], 'Home');
    }
}