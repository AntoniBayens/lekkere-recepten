<?php

namespace Framework\Kernel;

use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;

// interface voor middleware
interface MiddlewareInterface
{
    // verwerkt een request en geeft een response terug of gaat door naar de volgende middleware/controller
    public function process(RequestInterface $request, RequestHandlerInterface $handler): ResponseInterface;
}