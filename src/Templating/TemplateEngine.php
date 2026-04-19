<?php

namespace Framework\Templating;

use RuntimeException;

// simpele template engine om PHP templates te renderen
class TemplateEngine implements TemplateEngineInterface
{
    public function __construct(
        private string $templateDirectory
    ) {
    }

    public function render(string $template, mixed ...$params): string
    {
        // pad naar het template maken
        $path = rtrim($this->templateDirectory, '/') . '/' . $template;

        // checken of het bestand bestaat
        if (!is_file($path)) {
            throw new RuntimeException("Template niet gevonden: {$template}");
        }

        // variabelen beschikbaar maken in het template
        extract($params, EXTR_SKIP);

        // output opvangen (HTML)
        ob_start();
        include $path;

        return ob_get_clean();
    }
}