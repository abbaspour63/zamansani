<?php

declare(strict_types=1);

$pluginRoot = dirname(__DIR__, 2);

if (!defined('ABSPATH')) {
    define('ABSPATH', $pluginRoot . DIRECTORY_SEPARATOR);
}

require_once $pluginRoot . '/vendor/autoload.php';

use ZamanSani\Admission\Core\Container\Container;
use ZamanSani\Admission\Core\Providers\ServiceProvider;
use ZamanSani\Admission\Admission\Providers\AdmissionServiceProvider;
use ZamanSani\Admission\Admission\Services\AdmissionService;
use ZamanSani\Admission\Admission\Domain\Applicant\Repositories\ApplicantRepository;
use ZamanSani\Admission\Admission\Domain\Application\Repositories\ApplicationRepository;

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
$provider = new AdmissionServiceProvider();

$test('Provider implements ServiceProvider', function () use ($provider): void {
    if (!$provider instanceof ServiceProvider) {
        throw new RuntimeException('Invalid ServiceProvider.');
    }
});

$test('Provider register executes', function () use (
    $provider,
    $container
): void {
    $provider->register($container);
});

$test('AdmissionService is registered', function () use ($container): void {
    if (!$container->has(AdmissionService::class)) {
        throw new RuntimeException('AdmissionService not registered.');
    }
});

$test('ApplicantRepository is registered', function () use ($container): void {
    if (!$container->has(ApplicantRepository::class)) {
        throw new RuntimeException('ApplicantRepository not registered.');
    }
});

$test('ApplicationRepository is registered', function () use ($container): void {
    if (!$container->has(ApplicationRepository::class)) {
        throw new RuntimeException('ApplicationRepository not registered.');
    }
});

$test('Provider boot executes', function () use (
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

echo PHP_EOL . "All Provider tests passed!" . PHP_EOL;
