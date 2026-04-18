<?php

namespace App\Kernel;

use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Http\SessionInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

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
        $this->session->destroy();

        return $this->renderPage('logout.php', [
            'title' => 'Uitloggen',
            'message' => 'Je bent uitgelogd.',
        ], 'Uitloggen');
    }
}