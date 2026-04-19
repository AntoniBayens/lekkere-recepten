<?php

namespace Framework\Routing;

use Framework\Http\RequestInterface;

// interface voor de router die bepaalt welke controller bij een URL hoort
interface RouterInterface
{
    public function route(RequestInterface $request): callable;
}