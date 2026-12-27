<?php
namespace ZamanSani\Admission\Admission\Services;
use ZamanSani\Admission\Core\Logging\Logger;
use ZamanSani\Admission\Admission\Domain\Applicant\Entities\Applicant;
use ZamanSani\Admission\Admission\Domain\Applicant\Repositories\ApplicantRepository;
use ZamanSani\Admission\Admission\Domain\Application\Entities\Application;
use ZamanSani\Admission\Admission\Domain\Application\Repositories\ApplicationRepository;

defined('ABSPATH') || exit;

final class AdmissionService
{
    private Logger $logger;

    private ApplicantRepository $applicantRepository;

    private ApplicationRepository $applicationRepository;

    public function __construct(
        Logger $logger,
        ApplicantRepository $applicantRepository,
        ApplicationRepository $applicationRepository
    ) {
        $this->logger = $logger;
        $this->applicantRepository = $applicantRepository;
        $this->applicationRepository = $applicationRepository;
    }

    /**
     * Create an applicant and a draft application.
     */
    public function create(
        Applicant $applicant,
        string $applicantRole
    ): Application {
        $this->logger->info('Admission process started.');

        // Save applicant.
        $applicantId = $this->applicantRepository->save($applicant);

        if ($applicantId <= 0) {
            throw new \RuntimeException(
                'Failed to create applicant.'
            );
        }

        // Create draft application.
        $createdAt = new \DateTimeImmutable('now');

        $application = Application::createDraft(
            $applicantId,
            $createdAt
        );

        $application->updateApplicantRole(
            $applicantRole,
            $createdAt
        );

        // Save application.
        $applicationId = $this->applicationRepository->save(
            $application
        );

        if ($applicationId <= 0) {
            throw new \RuntimeException(
                'Failed to create application.'
            );
        }

        $this->logger->info(
            'Admission draft application created. ID: ' . $applicationId
        );

        return $application;
    }
}
