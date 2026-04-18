<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Framework\Http\Request;
use Framework\Kernel\KernelInterface;

$request = Request::fromGlobals();

/** @var KernelInterface $kernel */
$kernel = require __DIR__ . '/../config/services.php';

$response = $kernel->handle($request);

http_response_code($response->getStatusCode());

foreach ($response->getHeaders() as $name => $value) {
    header($name . ': ' . $value);
}

echo $response->getBody();