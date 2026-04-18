<?php

namespace Framework\Kernel;

use Framework\Http\Response;
use Framework\Http\ResponseInterface;
use Framework\Templating\TemplateEngineInterface;

abstract class AbstractKernel implements KernelInterface
{
    public function __construct(
        private TemplateEngineInterface $templateEngine
    ) {
    }

    protected function renderPage(string $template, array $data = [], string $title = 'Makkelijke Recepten'): ResponseInterface
    {
        $content = $this->templateEngine->render($template, ...$data);

        $html = $this->templateEngine->render(
            'layout.php',
            title: $title,
            content: $content
        );

        return (new Response())
            ->withHeader('Content-Type', 'text/html; charset=UTF-8')
            ->withBody($html);
    }
}