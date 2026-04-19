<?php

namespace Framework\Container;

use Psr\Container\ContainerExceptionInterface;
use RuntimeException;

// exception voor fouten in de container
class ContainerException extends RuntimeException implements ContainerExceptionInterface
{
}