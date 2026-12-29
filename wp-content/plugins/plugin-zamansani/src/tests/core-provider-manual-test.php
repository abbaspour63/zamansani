<?php

declare(strict_types=1);

$pluginRoot = dirname(__DIR__, 2);

if (!defined('ABSPATH')) {
    define('ABSPATH', $pluginRoot . DIRECTORY_SEPARATOR);
}
if (!defined('ZS_ADMISSION_PATH')) {
    define('ZS_ADMISSION_PATH', $pluginRoot . DIRECTORY_SEPARATOR);
}
if (!function_exists('trailingslashit')) {
    function trailingslashit(string $value): string
    {
        return rtrim($value, '/\\') . DIRECTORY_SEPARATOR;
    }
}

require_once $pluginRoot . '/vendor/autoload.php';

use ZamanSani\Admission\Core\Container\Container;
use ZamanSani\Admission\Core\Providers\CoreServiceProvider;
use ZamanSani\Admission\Core\Providers\ServiceProvider;
use ZamanSani\Admission\Core\Logging\Logger;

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
    } catch (Throwable $exception) {
        echo "[FAIL] {$name}: {$exception->getMessage()}" . PHP_EOL;
        $failed++;
    }
};

$container = new Container();
$provider = new CoreServiceProvider();

$test('CoreServiceProvider implements ServiceProvider', function () use ($provider): void {
    if (!$provider instanceof ServiceProvider) {
        throw new RuntimeException('Invalid ServiceProvider.');
    }
});

$test('CoreServiceProvider register executes', function () use (
    $provider,
    $container
): void {
    $provider->register($container);
});

$test('Logger is registered', function () use ($container): void {
    if (!$container->has(Logger::class)) {
        throw new RuntimeException('Logger is not registered.');
    }
});

$test('Logger resolves successfully', function () use ($container): void {
    if (!$container->get(Logger::class) instanceof Logger) {
        throw new RuntimeException('Invalid Logger instance.');
    }
});

$test('Logger follows Singleton lifecycle', function () use ($container): void {
    $first = $container->get(Logger::class);
    $second = $container->get(Logger::class);

    if ($first !== $second) {
        throw new RuntimeException('Logger instances are not identical.');
    }
});

$test('CoreServiceProvider boot executes', function () use (
    $provider,
    $container
): void {
    $provider->boot($container);
});

echo PHP_EOL;
echo "Passed: {$passed}" . PHP_EOL;
echo "Failed: {$failed}" . PHP_EOL;

if ($failed > 0) {
    exit(1);
}

echo PHP_EOL . "All CoreServiceProvider tests passed!" . PHP_EOL;