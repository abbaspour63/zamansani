<?php

namespace ZamanSani\Admission\Core\Bootstrap;

use ZamanSani\Admission\Core\Container\Container;
use ZamanSani\Admission\Core\Providers\ServiceProvider;

defined('ABSPATH') || exit;

final class Plugin
{
    private Container $container;

    /**
     * @var ServiceProvider[]
     */
    private array $providers = [];

    private bool $hasRun = false;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    /**
     * Add a service provider.
     */
    public function addProvider(ServiceProvider $provider): void
    {
        if ($this->hasRun) {
            throw new \LogicException(
                'Cannot add providers after the plugin has started.'
            );
        }

        $this->providers[] = $provider;
    }

    /**
     * Run the plugin lifecycle.
     */
    public function run(): void
    {
        // Prevent running the plugin more than once.
        if ($this->hasRun) {
            return;
        }

        $this->hasRun = true;

        // First: Register all Services.
        foreach ($this->providers as $provider) {
            $provider->register($this->container);
        }

        // Second: Boot all providers.
        foreach ($this->providers as $provider) {
            $provider->boot($this->container);
        }
    }
}
