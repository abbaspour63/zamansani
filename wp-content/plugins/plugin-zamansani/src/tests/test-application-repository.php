<?php
require_once dirname(__DIR__, 5) . '/wp-load.php';
defined('ABSPATH') || exit;
require_once dirname(__DIR__, 2) . '/vendor/autoload.php';
use ZamanSani\Admission\Admission\Domain\Applicant\Entities\Applicant;
use ZamanSani\Admission\Admission\Domain\Application\Entities\Application;
use ZamanSani\Admission\Admission\Infrastructure\Persistence\WpdbApplicantRepository;
use ZamanSani\Admission\Admission\Infrastructure\WpdbApplicationRepository;
global $wpdb;

$passed = 0;
$failed = 0;

function testApplicationRepository(string $name, callable $test): void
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

function assertApplicationRepository(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$applicantRepository = new WpdbApplicantRepository($wpdb);
$applicationRepository = new WpdbApplicationRepository($wpdb);

$applicantId = null;
$applicationId = null;

try {
    // Create an applicant fixture.
    $applicant = Applicant::create(
        'person',
        'Application Repository Test',
        'TEST' . time(),
        '09179999999',
        null,
        null,
        ['position' => 'Manager']
    );

    $applicantId = $applicantRepository->save($applicant);

    assertApplicationRepository(
        $applicantId > 0,
        'Could not create applicant fixture.'
    );

    $createdAt = new DateTimeImmutable('now');

    // Test 1: Save a new draft.
    $application = Application::createDraft($applicantId, $createdAt);
    $application->updateApplicantRole('Sales Manager', $createdAt);

    $savedId = $applicationRepository->save($application);
    $applicationId = $savedId;

    testApplicationRepository('Save new draft application', function () use (
        $savedId,
        $application
    ) {
        assertApplicationRepository($savedId > 0, 'Invalid saved ID.');
        assertApplicationRepository(
            $application->getId() === $savedId,
            'Application entity ID was not assigned.'
        );
    });

    // Test 2: Find application by ID.
    $found = $applicationRepository->findById($applicationId);

    testApplicationRepository('Find application by ID', function () use (
        $found,
        $applicantId
    ) {
        assertApplicationRepository($found !== null, 'Application not found.');
        assertApplicationRepository(
            $found->getApplicantId() === $applicantId,
            'Applicant ID does not match.'
        );
        assertApplicationRepository(
            $found->getStatus() === 'draft',
            'Application status should be draft.'
        );
        assertApplicationRepository(
            $found->getApplicantRole() === 'Sales Manager',
            'Applicant role does not match.'
        );
    });

    // Test 3: Update an existing draft.
    $application->updateApplicantRole(
        'Business Development Manager',
        $createdAt->modify('+30 seconds')
    );

    $updatedId = $applicationRepository->save($application);

    testApplicationRepository('Update existing application', function () use (
        $updatedId,
        $applicationId
    ) {
        assertApplicationRepository(
            $updatedId === $applicationId,
            'Update created a different application ID.'
        );
    });

    // Test 4: Verify updated data.
    $updated = $applicationRepository->findById($applicationId);

    testApplicationRepository('Verify updated application data', function () use (
        $updated
    ) {
        assertApplicationRepository($updated !== null, 'Updated application not found.');
        assertApplicationRepository(
            $updated->getApplicantRole() === 'Business Development Manager',
            'Applicant role was not updated.'
        );
    });

    // Test 5: Invalid ID.
    $invalid = $applicationRepository->findById(0);

    testApplicationRepository('Return null for invalid ID', function () use ($invalid) {
        assertApplicationRepository(
            $invalid === null,
            'Expected null for ID 0.'
        );
    });

    // Test 6: Nonexistent ID.
    $missing = $applicationRepository->findById(999999999);

    testApplicationRepository('Return null for nonexistent ID', function () use ($missing) {
        assertApplicationRepository(
            $missing === null,
            'Expected null for nonexistent ID.'
        );
    });

    // Test 7: Submit application and assign its number.
    $submittedAt = $createdAt->modify('+1 minute');

    $application->submit($submittedAt);
    $application->assignApplicationNumber('ZS-TEST-' . time());

    $submittedId = $applicationRepository->save($application);

    testApplicationRepository('Save submitted application', function () use (
        $submittedId,
        $applicationId
    ) {
        assertApplicationRepository(
            $submittedId === $applicationId,
            'Submitted application ID changed.'
        );
    });

    // Test 8: Verify submitted application.
    $submitted = $applicationRepository->findById($applicationId);

    testApplicationRepository('Find submitted application', function () use ($submitted) {
        assertApplicationRepository(
            $submitted !== null,
            'Submitted application not found.'
        );
        assertApplicationRepository(
            $submitted->getStatus() === 'submitted',
            'Application status should be submitted.'
        );
        assertApplicationRepository(
            $submitted->getApplicationNumber() !== '',
            'Application number is empty.'
        );
        assertApplicationRepository(
            $submitted->getSubmittedAt() !== null,
            'Submitted date is missing.'
        );
    });

} catch (Throwable $e) {
    echo "[SETUP ERROR] {$e->getMessage()}\n";

} finally {
    // Delete application before applicant.
    if ($applicationId !== null) {
        $wpdb->delete(
            $wpdb->prefix . 'zs_applications',
            ['id' => $applicationId],
            ['%d']
        );
    }

    if ($applicantId !== null) {
        $wpdb->delete(
            $wpdb->prefix . 'zs_applicants',
            ['id' => $applicantId],
            ['%d']
        );
    }
}

echo "\n";
echo "Passed: {$passed}\n";
echo "Failed: {$failed}\n";