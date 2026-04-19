<?php

namespace App\Kernel;

use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

// controller voor de loginpagina
class LoginKernel extends AbstractKernel
{
    public function __construct(TemplateEngineInterface $templateEngine)
    {
        parent::__construct($templateEngine);
    }

    public function handle(RequestInterface $request): ResponseInterface
    {
        $message = '';

        // gebruiker ophalen
        $user = $request->getAttribute('user');

        // formulier verwerken
        if ($request->getMethod() === 'POST') {

            // checken of inloggen gelukt is
            if (!$user->isAnonymous()) {
                $message = 'Succesvol ingelogd als ' . $user->getUsername();
            } else {
                $message = 'Onjuiste gebruikersnaam of wachtwoord.';
            }
        }

        // pagina renderen
        return $this->renderPage(
            'login.php',
            [
                'title' => 'Inloggen',
                'message' => $message,
            ],
            'Inloggen'
        );
    }
}