<?php

namespace App\Kernel;

use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

// controller voor de homepage
class HomeKernel extends AbstractKernel
{
    public function __construct(TemplateEngineInterface $templateEngine)
    {
        parent::__construct($templateEngine);
    }

    public function handle(RequestInterface $request): ResponseInterface
    {
        // gebruiker ophalen
        $user = $request->getAttribute('user');

        // bericht maken afhankelijk van gebruiker
        if ($user->isAnonymous()) {
            $message = 'Welkom op de homepagina. Je bent niet ingelogd.';
        } else {
            $message = 'Welkom op de homepagina. Je bent ingelogd als ' . $user->getUsername() . '.';
        }

        // pagina renderen
        return $this->renderPage(
            'home.php',
            [
                'title' => 'Lekkere Recepten',
                'message' => $message,
                'user' => $user,
            ],
            'Home'
        );
    }
}