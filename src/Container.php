<?php

namespace SimpleFramework;

class Container
{
    private array $objectCache = [];
    private array $primitiveArguments = [];

    public function setArg(string $class, string $argument, mixed $value): void
    {
        if (!isset($this->primitiveArguments[$class])) {
            $this->primitiveArguments[$class] = [];
        }
        $this->primitiveArguments[$class][$argument] = $value;
    }

    public function build(string $class): object
    {
        if (!class_exists($class)) {
            throw new \RuntimeException("Class $class does not exist.");
        }

        // Check if an instance of this class already exists in the cache
        if (isset($this->objectCache[$class])) {
            return $this->objectCache[$class];
        }

        $ref = new \ReflectionClass($class);
        $constructor = $ref->getConstructor();

        // No constructor, just instantiate
        if (!$constructor || $constructor->getNumberOfParameters() === 0) {
            $object = new $class();
            $this->objectCache[$class] = $object;
            return $object;
        }

        $params = $constructor->getParameters();
        $dependencies = [];

        foreach ($params as $param) {
            $type = $param->getType();

            // If no type hint or it's a built-in type, we can't auto-resolve it
            if (!$type || $type->isBuiltin()) {
                $argName = $param->getName();
                if (
                    !isset($this->primitiveArguments[$class])
                    || !array_key_exists($argName, $this->primitiveArguments[$class])
                ) {
                    throw new \RuntimeException("No primitive argument value set for '\${$argName}' in class {$class}.");
                }
                $dependencies[] = $this->primitiveArguments[$class][$argName];
                continue;
            }

            $depClass = $type->getName();
            $dependencies[] = $this->build($depClass); // Recursively resolve
        }

        $object = $ref->newInstanceArgs($dependencies);

        $this->objectCache[$class] = $object;
        return $object;
    }
}

