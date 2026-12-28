<?php
namespace ZamanSani\Admission\Admission\Providers;
use ZamanSani\Admission\Core\Container\Container;
use ZamanSani\Admission\Core\Logging\Logger;
use ZamanSani\Admission\Core\Providers\ServiceProvider;
use ZamanSani\Admission\Admission\Services\AdmissionService;
use ZamanSani\Admission\Admission\Domain\Application\Repositories\ApplicationRepository;
use ZamanSani\Admission\Admission\Infrastructure\WpdbApplicationRepository;
use ZamanSani\Admission\Admission\Domain\Applicant\Repositories\ApplicantRepository;
use ZamanSani\Admission\Admission\Infrastructure\Persistence\WpdbApplicantRepository;

defined('ABSPATH') || exit;

final class AdmissionServiceProvider implements ServiceProvider
{
    /**
     * Register admission services.
     */
    public function register(Container $container): void
    {
      $container->singleton(
    AdmissionService::class,
    static function (Container $container): AdmissionService {
        return new AdmissionService(
            $container->get(Logger::class),
            $container->get(ApplicantRepository::class),
            $container->get(ApplicationRepository::class)
        );
    }
);
        $container->singleton(
    ApplicationRepository::class,
    static function (Container $container): ApplicationRepository {
        global $wpdb;

        if (!$wpdb instanceof \wpdb) {
            throw new \RuntimeException(
                'WordPress database connection is not available.'
            );
        }
                 
        return new WpdbApplicationRepository($wpdb);
    }
      
);

  $container->singleton(
    ApplicantRepository::class,
    static function (Container $container): ApplicantRepository {
        global $wpdb;

        if (!$wpdb instanceof \wpdb) {
            throw new \RuntimeException(
                'WordPress database connection is not available.'
            );
        }

        return new WpdbApplicantRepository($wpdb);
    }
);

}

      
    /**
     * Boot admission module.
     */
    public function boot(Container $container): void
    {
        // Admission hooks will be registered here.
    }
}
