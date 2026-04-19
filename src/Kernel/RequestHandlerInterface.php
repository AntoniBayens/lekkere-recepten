<?php

namespace Framework\Kernel;

use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;

// interface voor handlers die een request verwerken en een response teruggeven
interface RequestHandlerInterface
{
    public function handle(RequestInterface $request): ResponseInterface;
}