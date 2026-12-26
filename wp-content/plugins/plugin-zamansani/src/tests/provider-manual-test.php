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

$provider = new AdmissionServiceProvider();

$container = new Container();

if (!$provider instanceof ServiceProvider) {
    throw new RuntimeException('Invalid ServiceProvider.');
}

$provider->register($container);
$provider->boot($container);

echo "[PASS] AdmissionServiceProvider loaded." . PHP_EOL;
echo "[PASS] ServiceProvider interface implemented." . PHP_EOL;
echo "[PASS] Register executed." . PHP_EOL;
echo "[PASS] Boot executed." . PHP_EOL;
