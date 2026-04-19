<?php

namespace Framework\Kernel;

use Framework\AccessControl\FirewallInterface;
use Framework\Http\RequestInterface;
use Framework\Http\Response;
use Framework\Http\ResponseInterface;
use Framework\Templating\TemplateEngineInterface;

// middleware die checkt of een gebruiker toegang heeft tot een pagina
class FirewallMiddleware implements MiddlewareInterface
{
    public function __construct(
        private FirewallInterface $firewall,
        private TemplateEngineInterface $templateEngine
    ) {
    }

    public function process(RequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        // gebruiker ophalen
        $user = $request->getAttribute('user');

        // checken of gebruiker toegang heeft tot deze pagina
        if (!$this->firewall->accepts($request, $user)) {

            // 403 pagina renderen
            $content = $this->templateEngine->render('403.php');
            $html = $this->templateEngine->render(
                'layout.php',
                title: '403 - Toegang geweigerd',
                content: $content
            );

            return (new Response())
                ->withStatusCode(403)
                ->withHeader('Content-Type', 'text/html; charset=UTF-8')
                ->withBody($html);
        }

        // als gebruiker toegang heeft dan volgende middleware of controller aanroepen
        return $handler->handle($request);
    }
}