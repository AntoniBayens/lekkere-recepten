<?php

namespace Framework\Container;

use Psr\Container\ContainerInterface;
use ReflectionClass;
use ReflectionNamedType;
use Throwable;

class IoCContainer implements ContainerInterface
{
    // Hierin bewaar ik de service-definities
    private array $definitions = [];

    // Hierin bewaar ik singleton-instanties die al zijn aangemaakt
    private array $instances = [];

    // Losse string-parameters, zoals template map of database pad
    private array $parameters = [];

    public function registerService(
        string $id,
        ?string $class = null,
        bool $singleton = true,
        array $arguments = []
    ): void {
        $this->definitions[$id] = [
            'class' => $class ?? $id,
            'singleton' => $singleton,
            'arguments' => $arguments,
        ];
    }

    public function registerString(string $id, string $value): void
    {
        $this->parameters[$id] = $value;
    }

    public function get(string $id): mixed
    {
        if (array_key_exists($id, $this->parameters)) {
            return $this->parameters[$id];
        }

        if (array_key_exists($id, $this->instances)) {
            return $this->instances[$id];
        }

        try {
            $definition = $this->getDefinition($id);
            $object = $this->create($definition['class'], $definition['arguments']);

            if ($definition['singleton']) {
                $this->instances[$id] = $object;
            }

            return $object;
        } catch (NotFoundException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new ContainerException(
                "Failed to create service '{$id}': " . $e->getMessage(),
                0,
                $e
            );
        }
    }

    public function has(string $id): bool
    {
        if (array_key_exists($id, $this->parameters)) {
            return true;
        }

        if (array_key_exists($id, $this->definitions)) {
            return true;
        }

        if (class_exists($id)) {
            return true;
        }

        if (interface_exists($id)) {
            $guessedClass = $this->guessClassNameFromInterface($id);
            return $guessedClass !== null && class_exists($guessedClass);
        }

        return false;
    }

    private function getDefinition(string $id): array
    {
        if (array_key_exists($id, $this->definitions)) {
            return $this->definitions[$id];
        }

        if (class_exists($id)) {
            return [
                'class' => $id,
                'singleton' => true,
                'arguments' => [],
            ];
        }

        if (interface_exists($id)) {
            $guessedClass = $this->guessClassNameFromInterface($id);

            if ($guessedClass !== null && class_exists($guessedClass)) {
                return [
                    'class' => $guessedClass,
                    'singleton' => true,
                    'arguments' => [],
                ];
            }
        }

        throw new NotFoundException("Service '{$id}' not found.");
    }

    // Als iets eindigt op Interface probeer ik dezelfde naam zonder Interface
    private function guessClassNameFromInterface(string $id): ?string
    {
        if (str_ends_with($id, 'Interface')) {
            return substr($id, 0, -9);
        }

        return null;
    }

    private function create(string $className, array $configuredArguments = []): object
    {
        $reflectionClass = new ReflectionClass($className);

        if (!$reflectionClass->isInstantiable()) {
            throw new ContainerException("Class '{$className}' is not instantiable.");
        }

        $constructor = $reflectionClass->getConstructor();

        if ($constructor === null) {
            return $reflectionClass->newInstance();
        }

        $arguments = [];

        foreach ($constructor->getParameters() as $parameter) {
            $parameterName = $parameter->getName();

            // Eerst kijk ik of een argument handmatig is geconfigureerd
            if (array_key_exists($parameterName, $configuredArguments)) {
                $arguments[] = $this->resolveValue($configuredArguments[$parameterName]);
                continue;
            }

            // Daarna probeer ik autowiring op basis van typehint
            $type = $parameter->getType();

            if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
                $arguments[] = $this->get($type->getName());
                continue;
            }

            // Als er een defaultwaarde is, gebruik ik die
            if ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
                continue;
            }

            throw new ContainerException(
                "Cannot resolve constructor parameter \${$parameterName} for class '{$className}'."
            );
        }

        return $reflectionClass->newInstanceArgs($arguments);
    }

    private function resolveValue(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map(fn($item) => $this->resolveValue($item), $value);
        }

        // Strings die met @ beginnen zie ik als verwijzing naar een service
        if (is_string($value) && str_starts_with($value, '@')) {
            return $this->get(substr($value, 1));
        }

        return $value;
    }
}