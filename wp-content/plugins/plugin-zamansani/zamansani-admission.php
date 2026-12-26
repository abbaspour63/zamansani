<?php
/**
 * Plugin Name: ZamanSani Admission
 * Description: Admission and showroom management system for ZamanSani Marketing.
 * Version: 1.0.0
 * Author: ZamanSani
 * Text Domain: zamansani-admission
 */

defined('ABSPATH') || exit;

/*
|--------------------------------------------------------------------------
| Plugin Constants
|--------------------------------------------------------------------------
*/

if (!defined('ZS_ADMISSION_VERSION')) {
    define('ZS_ADMISSION_VERSION', '1.0.0');
}

if (!defined('ZS_ADMISSION_PATH')) {
    define('ZS_ADMISSION_PATH', plugin_dir_path(__FILE__));
}

if (!defined('ZS_ADMISSION_URL')) {
    define('ZS_ADMISSION_URL', plugin_dir_url(__FILE__));
}

/*
|--------------------------------------------------------------------------
| Composer Autoloader
|--------------------------------------------------------------------------
*/

$autoload = ZS_ADMISSION_PATH . 'vendor/autoload.php';

if (!is_file($autoload) || !is_readable($autoload)) {
    error_log(
        '[ZamanSani Admission] Composer autoloader not found. Run composer install.'
    );

    return;
}

require_once $autoload;

/*
|--------------------------------------------------------------------------
| Database Installation
|--------------------------------------------------------------------------
*/

register_activation_hook(
    __FILE__,
    [
        \ZamanSani\Admission\Core\Database\DatabaseInstaller::class,
        'install'
    ]
);

add_action(
    'plugins_loaded',
    [
        \ZamanSani\Admission\Core\Database\DatabaseInstaller::class,
        'maybeUpgrade'
    ],
    5
);

/*
|--------------------------------------------------------------------------
| Plugin Bootstrap
|--------------------------------------------------------------------------
*/

add_action('plugins_loaded', static function (): void {

    try {
        $container = new \ZamanSani\Admission\Core\Container\Container();

        $plugin = new \ZamanSani\Admission\Core\Bootstrap\Plugin(
            $container
        );

        $plugin->addProvider(
            new \ZamanSani\Admission\Core\Providers\CoreServiceProvider()
        );

        $plugin->addProvider(
            new \ZamanSani\Admission\Admission\Providers\AdmissionServiceProvider()
        );

        $plugin->run();

    } catch (\Throwable $exception) {

        error_log(
            sprintf(
                '[ZamanSani Admission] Bootstrap failed: %s in %s:%d',
                $exception->getMessage(),
                $exception->getFile(),
                $exception->getLine()
            )
        );

    }

});
