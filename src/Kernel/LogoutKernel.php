<?php

namespace App\Kernel;

use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Http\SessionInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

// controller voor de logoutpagina
class LogoutKernel extends AbstractKernel
{
    public function __construct(
        TemplateEngineInterface $templateEngine,
        private SessionInterface $session
    ) {
        parent::__construct($templateEngine);
    }

    public function handle(RequestInterface $request): ResponseInterface
    {
        // sessie verwijderen (uitloggen)
        $this->session->destroy();

        // pagina renderen
        return $this->renderPage(
            'logout.php',
            [
                'title' => 'Uitloggen',
                'message' => 'Je bent uitgelogd.',
            ],
            'Uitloggen'
        );
    }
}