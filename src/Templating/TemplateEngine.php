<?php

namespace Framework\Templating;

use RuntimeException;

class TemplateEngine implements TemplateEngineInterface
{
    public function __construct(
        private string $templateDirectory
    ) {
    }

    public function render(string $template, mixed ...$params): string
    {
        // Pad opbouwen met alleen forward slashes (zoals vereist in de opdracht)
        $path = rtrim($this->templateDirectory, '/') . '/' . $template;

        // Check of het template bestaat
        if (!is_file($path)) {
            throw new RuntimeException("Template not found: {$template}");
        }

        // Variabelen beschikbaar maken in template
        extract($params, EXTR_SKIP);

        // Output buffering gebruiken om HTML op te vangen
        ob_start();
        include $path;

        return ob_get_clean();
    }
}