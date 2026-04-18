<?php

namespace Framework\Routing;

use Framework\Http\RequestInterface;

interface RouterInterface
{
    public function route(RequestInterface $request): callable;
}