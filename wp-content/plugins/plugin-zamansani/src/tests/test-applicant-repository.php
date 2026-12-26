<?php
require_once dirname(__DIR__, 5) . '/wp-load.php';

defined('ABSPATH') || exit;

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

use ZamanSani\Admission\Admission\Domain\Applicant\Entities\Applicant;
use ZamanSani\Admission\Admission\Infrastructure\Persistence\WpdbApplicantRepository;

global $wpdb;

$passed = 0;
$failed = 0;

function test(string $name, callable $callback): void
{
    global $passed, $failed;

    try {
        $callback();
        $passed++;
        echo "[PASS] {$name}\n";
    } catch (Throwable $e) {
        $failed++;
        echo "[FAIL] {$name}: {$e->getMessage()}\n";
    }
}

function expect(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$repository = new WpdbApplicantRepository($wpdb);

$nationalId = 'TEST' . time();

$applicantId = null;
$companyApplicantId = null;

try {

    // 1. Save applicant

    test('Save applicant', function () use (
        $repository,
        $nationalId,
        &$applicantId
    ) {
        $applicant = Applicant::create(
            'person',
            'Test Applicant',
            $nationalId,
            '09170000000',
            null,
            null,
            [
                'position' => 'Sales Manager',
            ]
        );

        $applicantId = $repository->save($applicant);

        expect($applicantId > 0, 'Applicant ID must be positive.');
    });


    // 2. Find applicant by ID

    test('Find applicant by ID', function () use (
        $repository,
        &$applicantId,
        $nationalId
    ) {
        $applicant = $repository->findById($applicantId);

        expect($applicant !== null, 'Applicant was not found.');

        expect(
            $applicant->getFullName() === 'Test Applicant',
            'Full name does not match.'
        );

        expect(
            $applicant->getNationalId() === $nationalId,
            'National ID does not match.'
        );

        expect(
            $applicant->getId() === $applicantId,
            'Applicant ID does not match.'
        );

        expect(
            $applicant->getPosition() === 'Sales Manager',
            'Position does not match.'
        );
    });


    // 3. Update applicant

    test('Update applicant without creating duplicate', function () use (
        $repository,
        &$applicantId
    ) {
        $applicant = $repository->findById($applicantId);

        expect(
            $applicant !== null,
            'Applicant was not found.'
        );

        $applicant->updatePosition('Marketing Manager');

        $savedId = $repository->save($applicant);

        expect(
            $savedId === $applicantId,
            'Update returned a different applicant ID.'
        );

        $updatedApplicant = $repository->findById($applicantId);

        expect(
            $updatedApplicant !== null,
            'Updated applicant was not found.'
        );

        expect(
            $updatedApplicant->getPosition() === 'Marketing Manager',
            'Position was not updated correctly.'
        );

        expect(
            $updatedApplicant->getId() === $applicantId,
            'Applicant ID changed after update.'
        );
    });


    // 4. Return null for invalid ID

    test('Return null for invalid ID', function () use ($repository) {
        $applicant = $repository->findById(0);

        expect(
            $applicant === null,
            'Expected null for invalid ID.'
        );
    });


    // 5. Save company applicant

    test('Save company applicant', function () use (
        $repository,
        &$companyApplicantId
    ) {
        $companyApplicant = Applicant::create(
            'company',
            'Test Company',
            'COMP' . time(),
            '09171111111',
            'Company Address',
            '1234567890',
            [
                'position' => 'CEO',
                'company_type' => 'Private',
                'company_name' => 'ZamanSani Test Company',
                'company_national_id' => '14001234567',
                'company_registration_number' => '12345',
                'company_address' => 'Tehran',
                'company_phone' => '02112345678',
            ]
        );

        $companyApplicantId = $repository->save($companyApplicant);

        expect(
            $companyApplicantId > 0,
            'Company applicant ID must be positive.'
        );
    });


    // 6. Find company applicant

    test('Find company applicant with company details', function () use (
        $repository,
        &$companyApplicantId
    ) {
        $applicant = $repository->findById($companyApplicantId);

        expect(
            $applicant !== null,
            'Company applicant was not found.'
        );

        expect(
            $applicant->getApplicantType() === 'company',
            'Applicant type does not match.'
        );

        expect(
            $applicant->getCompanyName() === 'ZamanSani Test Company',
            'Company name does not match.'
        );

        expect(
            $applicant->getCompanyNationalId() === '14001234567',
            'Company national ID does not match.'
        );

        expect(
            $applicant->getCompanyRegistrationNumber() === '12345',
            'Company registration number does not match.'
        );
    });


    // 7. Save and retrieve CEO and legal representative

    test('Save and retrieve CEO and legal representative', function () use (
        $repository,
        &$companyApplicantId
    ) {
        $applicant = $repository->findById($companyApplicantId);

        expect(
            $applicant !== null,
            'Company applicant was not found.'
        );

        $applicant->updateCeoInfo(
            'Test CEO',
            '0012345678',
            '09172222222',
            'CEO Address',
            '1111111111'
        );

        $applicant->updateLegalRepresentativeInfo(
            'Test Representative',
            '0098765432',
            '09173333333'
        );

        $applicant->updateCorrespondenceEmail('test@example.com');

        $repository->save($applicant);

        $updatedApplicant = $repository->findById($companyApplicantId);

        expect(
            $updatedApplicant !== null,
            'Updated company applicant was not found.'
        );

        expect(
            $updatedApplicant->getCeoName() === 'Test CEO',
            'CEO name does not match.'
        );

        expect(
            $updatedApplicant->getCeoNationalId() === '0012345678',
            'CEO national ID does not match.'
        );

        expect(
            $updatedApplicant->getLegalRepresentativeName() === 'Test Representative',
            'Legal representative name does not match.'
        );

        expect(
            $updatedApplicant->getLegalRepresentativeNationalId() === '0098765432',
            'Legal representative national ID does not match.'
        );

        expect(
            $updatedApplicant->getCorrespondenceEmail() === 'test@example.com',
            'Correspondence email does not match.'
        );
    });

} finally {

    // Cleanup test records

    if ($applicantId !== null) {
        $wpdb->delete(
            $wpdb->prefix . 'zs_applicants',
            ['id' => $applicantId],
            ['%d']
        );
    }

    if ($companyApplicantId !== null) {
        $wpdb->delete(
            $wpdb->prefix . 'zs_applicants',
            ['id' => $companyApplicantId],
            ['%d']
        );
    }
}

echo "\nPassed: {$passed}\n";
echo "Failed: {$failed}\n";
