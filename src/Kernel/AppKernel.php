<?php

namespace App\Kernel;

use DomainException;
use Framework\Http\RequestInterface;
use Framework\Http\Response;
use Framework\Http\ResponseInterface;
use Framework\Kernel\KernelInterface;
use Framework\Kernel\RequestHandlerInterface;
use Framework\Kernel\MiddlewareRequestHandler;
use Framework\Routing\RouterInterface;
use Framework\Templating\TemplateEngineInterface;

// hoofd kernel van de applicatie
class AppKernel implements KernelInterface
{
    public function __construct(
        private RouterInterface $router,
        private TemplateEngineInterface $templateEngine,
        private array $middleware = []
    ) {
    }

    public function handle(RequestInterface $request): ResponseInterface
    {
        // laatste stap: controller uitvoeren
        $finalHandler = new class($this->router, $this->templateEngine) implements RequestHandlerInterface {
            public function __construct(
                private RouterInterface $router,
                private TemplateEngineInterface $templateEngine
            ) {
            }

            public function handle(RequestInterface $request): ResponseInterface
            {
                try {
                    $controller = $this->router->route($request);
                    return $controller($request);
                } catch (DomainException) {
                    $content = $this->templateEngine->render('404.php');
                    $html = $this->templateEngine->render(
                        'layout.php',
                        title: '404 - Pagina niet gevonden',
                        content: $content
                    );

                    return (new Response())
                        ->withStatusCode(404)
                        ->withHeader('Content-Type', 'text/html; charset=UTF-8')
                        ->withBody($html);
                }
            }
        };

        // middleware eerst uitvoeren, daarna pas de controller
        $handler = new MiddlewareRequestHandler($this->middleware, $finalHandler);

        return $handler->handle($request);
    }
}