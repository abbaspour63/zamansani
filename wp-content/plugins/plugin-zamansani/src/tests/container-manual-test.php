<?php

declare(strict_types=1);

$pluginRoot = dirname(__DIR__, 2);

if (!defined('ABSPATH')) {
    define('ABSPATH', $pluginRoot . DIRECTORY_SEPARATOR);
}

require_once $pluginRoot . '/src/Core/Container/Container.php';

final class ContainerTestNeedsArgument
{
    public function __construct(string $value)
    {
    }
}

$containerClass = \ZamanSani\Admission\Core\Container\Container::class;

$passed = 0;
$failed = 0;

$test = function (string $name, callable $callback) use (
    &$passed,
    &$failed
): void {
    try {
        $callback();
        echo "[PASS] {$name}" . PHP_EOL;
        $passed++;
    } catch (\Throwable $exception) {
        echo "[FAIL] {$name}: {$exception->getMessage()}" . PHP_EOL;
        $failed++;
    }
};

// Test 1: Transient
$test('Transient creates new instances', function () use ($containerClass): void {
    $container = new $containerClass();

    $container->bind(
        'test.transient',
        static fn() => new \stdClass()
    );

    $first = $container->get('test.transient');
    $second = $container->get('test.transient');

    if ($first === $second) {
        throw new \RuntimeException('Instances must be different.');
    }
});

// Test 2: Singleton
$test('Singleton returns the same instance', function () use ($containerClass): void {
    $container = new $containerClass();

    $container->singleton(
        'test.singleton',
        static fn() => new \stdClass()
    );

    $first = $container->get('test.singleton');
    $second = $container->get('test.singleton');

    if ($first !== $second) {
        throw new \RuntimeException('Instances must be identical.');
    }
});

// Test 3: Existing instance
$test('Instance returns the registered object', function () use ($containerClass): void {
    $container = new $containerClass();

    $existing = new \stdClass();

    $container->instance('test.instance', $existing);

    if ($container->get('test.instance') !== $existing) {
        throw new \RuntimeException('Registered object was not returned.');
    }
});

// Test 4: Missing service
$test('Missing service throws an exception', function () use ($containerClass): void {
    $container = new $containerClass();

    try {
        $container->get('test.missing');
    } catch (\RuntimeException $exception) {
        if (str_contains($exception->getMessage(), 'Service not found')) {
            return;
        }

        throw $exception;
    }

    throw new \RuntimeException('Expected exception was not thrown.');
});

// Test 5: Circular dependency
$test('Circular dependency is detected', function () use ($containerClass): void {
    $container = new $containerClass();

    $container->bind(
        'service.a',
        static fn($container) => $container->get('service.b')
    );

    $container->bind(
        'service.b',
        static fn($container) => $container->get('service.a')
    );

    try {
        $container->get('service.a');
    } catch (\RuntimeException $exception) {
        if (str_contains($exception->getMessage(), 'Circular dependency detected')) {
            return;
        }

        throw $exception;
    }

    throw new \RuntimeException('Circular dependency was not detected.');
});

// Test 6: Constructor arguments
$test('Required constructor arguments are checked', function () use ($containerClass): void {
    $container = new $containerClass();

    $container->bind(
        ContainerTestNeedsArgument::class,
        ContainerTestNeedsArgument::class
    );

    try {
        $container->get(ContainerTestNeedsArgument::class);
    } catch (\RuntimeException $exception) {
        if (str_contains($exception->getMessage(), 'requires constructor arguments')) {
            return;
        }

        throw $exception;
    }

    throw new \RuntimeException('Constructor argument check failed.');
});

// Results
echo PHP_EOL;
echo "Passed: {$passed}" . PHP_EOL;
echo "Failed: {$failed}" . PHP_EOL;

if ($failed > 0) {
    exit(1);
}

echo PHP_EOL . "All Container tests passed!" . PHP_EOL;
