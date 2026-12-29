<?php

declare(strict_types=1);

defined('ABSPATH') || define('ABSPATH', dirname(__DIR__, 2) . '/');

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

use ZamanSani\Admission\Core\Bootstrap\Plugin;
use ZamanSani\Admission\Core\Container\Container;
use ZamanSani\Admission\Core\Providers\ServiceProvider;

class TestServiceProvider implements ServiceProvider
{
    public array $events = [];

    public function register(Container $container): void
    {
        $this->events[] = 'register';
    }

    public function boot(Container $container): void
    {
        $this->events[] = 'boot';
    }
}
class OrderedTestServiceProvider implements ServiceProvider
{
    public static array $timeline = [];

    public function __construct(
        private string $name
    ) {}

    public function register(Container $container): void
    {
        self::$timeline[] = $this->name . ':register';
    }

    public function boot(Container $container): void
    {
        self::$timeline[] = $this->name . ':boot';
    }
}
$passed = 0;
$failed = 0;

function check(bool $condition, string $message): void
{
    global $passed, $failed;

    if ($condition) {
        echo "[PASS] {$message}" . PHP_EOL;
        $passed++;
    } else {
        echo "[FAIL] {$message}" . PHP_EOL;
        $failed++;
    }
}

$container = new Container();
$plugin = new Plugin($container);

$provider1 = new TestServiceProvider();
$provider2 = new TestServiceProvider();

$plugin->addProvider($provider1);
$plugin->addProvider($provider2);

$plugin->run();

check(
    $provider1->events === ['register', 'boot'],
    'First provider register and boot'
);

check(
    $provider2->events === ['register', 'boot'],
    'Second provider register and boot'
);

check(
    array_merge($provider1->events, $provider2->events)
        === ['register', 'boot', 'register', 'boot'],
    'Provider lifecycle events recorded'
);

// Running twice must not execute providers again.
$plugin->run();

check(
    $provider1->events === ['register', 'boot'],
    'Plugin cannot run providers twice'
);

// Adding providers after startup must throw LogicException.
$exceptionThrown = false;

try {
    $plugin->addProvider(new TestServiceProvider());
} catch (LogicException $exception) {
    $exceptionThrown = true;
}

check(
    $exceptionThrown,
    'Cannot add provider after plugin has started'
);


// Verify global registration happens before any provider boots.
OrderedTestServiceProvider::$timeline = [];

$orderedPlugin = new Plugin(new Container());

$orderedPlugin->addProvider(
    new OrderedTestServiceProvider('A')
);

$orderedPlugin->addProvider(
    new OrderedTestServiceProvider('B')
);

$orderedPlugin->run();

check(
    OrderedTestServiceProvider::$timeline === [
        'A:register',
        'B:register',
        'A:boot',
        'B:boot',
    ],
    'All providers register before any provider boots'
);
echo PHP_EOL;
echo "Passed: {$passed}" . PHP_EOL;
echo "Failed: {$failed}" . PHP_EOL;

if ($failed > 0) {
    exit(1);
}

echo "All Plugin Bootstrap tests passed!" . PHP_EOL;