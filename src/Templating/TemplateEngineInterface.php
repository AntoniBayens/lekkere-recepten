<?php

namespace Framework\Templating;

// interface voor de template engine die templates rendert
interface TemplateEngineInterface
{
    public function render(string $template, mixed ...$params): string;
}