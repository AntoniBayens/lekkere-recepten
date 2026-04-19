<?php

namespace Framework\Kernel;

use Framework\Http\Response;
use Framework\Http\ResponseInterface;
use Framework\Templating\TemplateEngineInterface;

// basis class voor alle kernels
abstract class AbstractKernel implements KernelInterface
{
    public function __construct(
        private TemplateEngineInterface $templateEngine
    ) {
    }

    // pagina renderen 
    protected function renderPage(string $template, array $data = [], string $title = 'Lekkere Recepten'): ResponseInterface
    {
        // template renderen
        $content = $this->templateEngine->render($template, ...$data);

        // layout renderen 
        $html = $this->templateEngine->render(
            'layout.php',
            title: $title,
            content: $content
        );

        // geeft response terug
        return (new Response())
            ->withHeader('Content-Type', 'text/html; charset=UTF-8')
            ->withBody($html);
    }
}