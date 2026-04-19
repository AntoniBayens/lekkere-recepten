<?php

namespace Framework\Container;

use Psr\Container\ContainerInterface;
use ReflectionClass;
use ReflectionNamedType;
use Throwable;

class IoCContainer implements ContainerInterface
{
    // definities van services die we kunnen maken
    private array $definitions = [];

    // instances van services die al gemaakt zijn (voor singletons)
    private array $instances = [];

    // string parameters die we kunnen gebruiken als argumenten bij het maken van services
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
                "Service '{$id}' kon niet worden gemaakt: " . $e->getMessage(),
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
            $class = $this->guessClassNameFromInterface($id);
            return $class !== null && class_exists($class);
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
            $class = $this->guessClassNameFromInterface($id);

            if ($class !== null && class_exists($class)) {
                return [
                    'class' => $class,
                    'singleton' => true,
                    'arguments' => [],
                ];
            }
        }

        throw new NotFoundException("Service '{$id}' bestaat niet.");
    }

    // als een interface eindigt op "Interface", proberen we de class te vinden zonder dat deel
    private function guessClassNameFromInterface(string $id): ?string
    {
        if (str_ends_with($id, 'Interface')) {
            return substr($id, 0, -9);
        }

        return null;
    }

    private function create(string $className, array $configuredArguments = []): object
    {
        $class = new ReflectionClass($className);

        if (!$class->isInstantiable()) {
            throw new ContainerException("Class '{$className}' kan niet gemaakt worden.");
        }

        $constructor = $class->getConstructor();

        if ($constructor === null) {
            return $class->newInstance();
        }

        $args = [];

        foreach ($constructor->getParameters() as $parameter) {
            $name = $parameter->getName();

            // kijken of er een argument is opgegeven in de configuratie
            if (array_key_exists($name, $configuredArguments)) {
                $args[] = $this->resolveValue($configuredArguments[$name]);
                continue;
            }

            // proberen te resolven op type
            $type = $parameter->getType();

            if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
                $args[] = $this->get($type->getName());
                continue;
            }

            // kijken of er een default value is
            if ($parameter->isDefaultValueAvailable()) {
                $args[] = $parameter->getDefaultValue();
                continue;
            }

            throw new ContainerException(
                "Parameter \${$name} kon niet worden ingevuld voor class '{$className}'."
            );
        }

        return $class->newInstanceArgs($args);
    }

    private function resolveValue(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map(fn($item) => $this->resolveValue($item), $value);
        }

        // als de waarde begint met @, dan verwijst die naar een andere service
        if (is_string($value) && str_starts_with($value, '@')) {
            return $this->get(substr($value, 1));
        }

        return $value;
    }
}