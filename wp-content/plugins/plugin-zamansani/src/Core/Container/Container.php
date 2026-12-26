<?php

namespace ZamanSani\Admission\Core\Container;

defined('ABSPATH') || exit;

final class Container
{
    private array $bindings = [];

    private array $instances = [];

    private array $resolving = [];

    /**
     * Register a transient binding.
     */
    public function bind(
        string $abstract,
        callable|string $concrete
    ): void {
        $this->bindings[$abstract] = [
            'concrete' => $concrete,
            'shared' => false,
        ];

        unset($this->instances[$abstract]);
    }

    /**
     * Register a singleton binding.
     */
    public function singleton(
        string $abstract,
        callable|string $concrete
    ): void {
        $this->bindings[$abstract] = [
            'concrete' => $concrete,
            'shared' => true,
        ];

        unset($this->instances[$abstract]);
    }

    /**
     * Register an existing object.
     */
    public function instance(
        string $abstract,
        object $instance
    ): void {
        unset($this->bindings[$abstract]);

        $this->instances[$abstract] = $instance;
    }

    /**
     * Check whether a service exists.
     */
    public function has(string $abstract): bool
    {
        return array_key_exists($abstract, $this->bindings)
            || array_key_exists($abstract, $this->instances);
    }

    /**
     * Resolve a service.
     */
    public function get(string $abstract): object
    {
        // Return an existing instance.
        if (array_key_exists($abstract, $this->instances)) {
            return $this->instances[$abstract];
        }

        // Check whether the service is registered.
        if (!array_key_exists($abstract, $this->bindings)) {
            throw new \RuntimeException(
                "Service not found: {$abstract}"
            );
        }

        // Detect circular dependencies.
        if (isset($this->resolving[$abstract])) {
            $chain = implode(' -> ', array_keys($this->resolving));

            throw new \RuntimeException(
                "Circular dependency detected: {$chain} -> {$abstract}"
            );
        }

        $this->resolving[$abstract] = true;

        try {

            $binding = $this->bindings[$abstract];
            $concrete = $binding['concrete'];

            // Resolve a class.
            if (
                is_string($concrete)
                && (class_exists($concrete) || interface_exists($concrete))
            ) {
                $reflection = new \ReflectionClass($concrete);

                if (!$reflection->isInstantiable()) {
                    throw new \RuntimeException(
                        "Service is not instantiable: {$concrete}"
                    );
                }

                $constructor = $reflection->getConstructor();

                if (
                    $constructor !== null
                    && $constructor->getNumberOfRequiredParameters() > 0
                ) {
                    throw new \RuntimeException(
                        "Service {$concrete} requires constructor arguments. "
                        . "Register it using a factory."
                    );
                }

                $object = $reflection->newInstance();

            } elseif (is_callable($concrete)) {

                // Resolve using a factory.
                $object = $concrete($this);

            } else {

                throw new \RuntimeException(
                    "Invalid service definition: {$abstract}"
                );
            }

            // Ensure that the factory returns an object.
            if (!is_object($object)) {
                throw new \UnexpectedValueException(
                    "Service must resolve to an object: {$abstract}"
                );
            }

            // Cache singleton instances.
            if ($binding['shared']) {
                $this->instances[$abstract] = $object;
            }

            return $object;

        } finally {

            // Always clear the resolving state.
            unset($this->resolving[$abstract]);
        }
    }
}
