<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

// container met alle services opgehaald uit services.php
$container = require __DIR__ . '/../config/services.php';

use Framework\Http\Request;
use Framework\Kernel\KernelInterface;

// request object aanmaken op basis van $_SERVER, $_GET, $_POST, $_COOKIE, $_FILES
$request = Request::fromGlobals();

// kernel ophalen uit container
$kernel = $container->get(KernelInterface::class);

// verwerkt request en geeft een response terug
$response = $kernel->handle($request);

// Zet de HTTP status code van de response
http_response_code($response->getStatusCode());

// alle headers van de response zetten
foreach ($response->getHeaders() as $name => $value) {
    header("$name: $value");
}

// inhoud van de response body wordt getoond
echo $response->getBody();

?>