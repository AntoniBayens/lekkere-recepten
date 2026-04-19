<?php

namespace Framework\Container;

use Psr\Container\NotFoundExceptionInterface;
use RuntimeException;

// exception voor als een service niet gevonden kan worden in de container
class NotFoundException extends RuntimeException implements NotFoundExceptionInterface
{
}