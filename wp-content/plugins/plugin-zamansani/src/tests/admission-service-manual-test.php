<?php

declare(strict_types=1);

$pluginRoot = dirname(__DIR__, 2);

$wpLoad = dirname($pluginRoot, 3) . '/wp-load.php';

// Check WordPress installation.
if (!is_file($wpLoad)) {
    die("[FAIL] WordPress wp-load.php not found." . PHP_EOL);
}

// Load WordPress.
require_once $wpLoad;

// Load Composer.
require_once $pluginRoot . '/vendor/autoload.php';

use ZamanSani\Admission\Core\Container\Container;
use ZamanSani\Admission\Core\Providers\CoreServiceProvider;
use ZamanSani\Admission\Admission\Providers\AdmissionServiceProvider;
use ZamanSani\Admission\Admission\Services\AdmissionService;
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

    } catch (\Throwable $exception) {

        echo "[FAIL] {$name}: "
            . $exception->getMessage()
            . PHP_EOL;

        $failed++;
    }
};

// Create Container.
$container = new Container();

// Register Providers.
$coreProvider = new CoreServiceProvider();
$admissionProvider = new AdmissionServiceProvider();

$coreProvider->register($container);
$admissionProvider->register($container);

// Test 1: Logger registration.
$test('Logger is registered', function () use ($container): void {
    if (!$container->has(Logger::class)) {
        throw new \RuntimeException('Logger not registered.');
    }
});

// Test 2: AdmissionService registration.
$test('AdmissionService is registered', function () use ($container): void {
    if (!$container->has(AdmissionService::class)) {
        throw new \RuntimeException('AdmissionService not registered.');
    }
});

// Test 3: Constructor injection.
$test('AdmissionService resolves successfully', function () use ($container): void {
    $service = $container->get(AdmissionService::class);

    if (!$service instanceof AdmissionService) {
        throw new \RuntimeException('Invalid service instance.');
    }
});

// Test 4: Singleton.
$test('AdmissionService is Singleton', function () use ($container): void {
    $first = $container->get(AdmissionService::class);
    $second = $container->get(AdmissionService::class);

    if ($first !== $second) {
        throw new \RuntimeException('Different instances returned.');
    }
});

// Test 5: Logger writes admission process log.
$test('Admission process log is written', function () use ($container): void {

    $logger = $container->get(Logger::class);

    $logFile = ZS_ADMISSION_PATH . 'logs/admission.log';

    $previousSize = is_file($logFile)
        ? filesize($logFile)
        : 0;

    $logger->info('Admission process started.');

    clearstatcache(true, $logFile);

    $contents = is_file($logFile)
        ? file_get_contents($logFile)
        : false;

    $newContent = is_string($contents)
        ? substr($contents, $previousSize)
        : '';

    if (!str_contains($newContent, 'Admission process started.')) {
        throw new \RuntimeException('Admission log was not written.');
    }
});
// Results.
echo PHP_EOL;
echo "Passed: {$passed}" . PHP_EOL;
echo "Failed: {$failed}" . PHP_EOL;

if ($failed > 0) {
    exit(1);
}

echo PHP_EOL . "All AdmissionService tests passed!" . PHP_EOL;

