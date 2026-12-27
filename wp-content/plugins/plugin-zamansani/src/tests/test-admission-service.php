<?php
require_once dirname(__DIR__, 5) . '/wp-load.php';
defined('ABSPATH') || exit;
require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

use ZamanSani\Admission\Core\Logging\Logger;
use ZamanSani\Admission\Admission\Services\AdmissionService;
use ZamanSani\Admission\Admission\Domain\Applicant\Entities\Applicant;
use ZamanSani\Admission\Admission\Domain\Applicant\Repositories\ApplicantRepository;
use ZamanSani\Admission\Admission\Domain\Application\Repositories\ApplicationRepository;
use ZamanSani\Admission\Admission\Infrastructure\Persistence\WpdbApplicantRepository;
use ZamanSani\Admission\Admission\Infrastructure\WpdbApplicationRepository;

global $wpdb;

$passed = 0;
$failed = 0;

function testAdmissionService(string $name, callable $test): void
{
    global $passed, $failed;

    try {
        $test();
        $passed++;
        echo "[PASS] {$name}\n";
    } catch (Throwable $e) {
        $failed++;
        echo "[FAIL] {$name}: {$e->getMessage()}\n";
    }
}

function assertAdmissionService(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$applicantRepository = new WpdbApplicantRepository($wpdb);
$applicationRepository = new WpdbApplicationRepository($wpdb);

$service = new AdmissionService(
    new Logger(),
    $applicantRepository,
    $applicationRepository
);

$applicant = null;
$application = null;

try {
    $applicant = Applicant::create(
        'person',
        'Admission Service Test',
        'TEST' . time(),
        '09179999999',
        null,
        null,
        ['position' => 'Manager']
    );

    // Test service creation.
    $application = $service->create(
        $applicant,
        'Sales Manager'
    );

    testAdmissionService('Create applicant and draft application', function () use (
        $applicant,
        $application
    ) {
        assertAdmissionService(
            $applicant->getId() !== null,
            'Applicant ID was not assigned.'
        );

        assertAdmissionService(
            $application->getId() !== null,
            'Application ID was not assigned.'
        );
    });

    // Test application status.
    testAdmissionService('Application has draft status', function () use ($application) {
        assertAdmissionService(
            $application->getStatus() === 'draft',
            'Application status is not draft.'
        );
    });

    // Test applicant relationship.
    testAdmissionService('Application belongs to correct applicant', function () use (
        $applicant,
        $application
    ) {
        assertAdmissionService(
            $application->getApplicantId() === $applicant->getId(),
            'Applicant relationship is incorrect.'
        );
    });

    // Test applicant role.
    testAdmissionService('Application applicant role is correct', function () use ($application) {
        assertAdmissionService(
            $application->getApplicantRole() === 'Sales Manager',
            'Applicant role does not match.'
        );
    });

    // Verify persistence in database.
    testAdmissionService('Applicant persisted in database', function () use ($applicantRepository, $applicant) {
        $found = $applicantRepository->findById($applicant->getId());

        assertAdmissionService(
            $found !== null,
            'Applicant was not found in database.'
        );
    });

    testAdmissionService('Application persisted in database', function () use ($applicationRepository, $application) {
        $found = $applicationRepository->findById($application->getId());

        assertAdmissionService(
            $found !== null,
            'Application was not found in database.'
        );
    });

} catch (Throwable $e) {
    echo "[SETUP ERROR] {$e->getMessage()}\n";

} finally {
    if ($application !== null && $application->getId() !== null) {
        $wpdb->delete(
            $wpdb->prefix . 'zs_applications',
            ['id' => $application->getId()],
            ['%d']
        );
    }

    if ($applicant !== null && $applicant->getId() !== null) {
        $wpdb->delete(
            $wpdb->prefix . 'zs_applicants',
            ['id' => $applicant->getId()],
            ['%d']
        );
    }
}

echo "\n";
echo "Passed: {$passed}\n";
echo "Failed: {$failed}\n";
