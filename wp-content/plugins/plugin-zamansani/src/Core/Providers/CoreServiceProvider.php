<?php

namespace ZamanSani\Admission\Core\Providers;

use ZamanSani\Admission\Core\Container\Container;
use ZamanSani\Admission\Core\Logging\Logger;

defined('ABSPATH') || exit;

final class CoreServiceProvider implements ServiceProvider
{
    /**
     * Register core Services.
     */
    public function register(Container $container): void
    {
        $container->singleton(
            Logger::class,
            static function (): Logger {
                return new Logger();
            }
        );
    }

    /**
     * Boot core Services.
     */

    public function boot(Container $container): void
    {

    }
}
