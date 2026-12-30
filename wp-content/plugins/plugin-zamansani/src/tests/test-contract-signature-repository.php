<?php

declare(strict_types=1);

require_once dirname(__DIR__, 5) . '/wp-load.php';
require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

use ZamanSani\Admission\Admission\Domain\Contract\Entities\ContractSignature;
use ZamanSani\Admission\Admission\Infrastructure\Persistence\WpdbContractSignatureRepository;

global $wpdb;

$passed = 0;
$failed = 0;

function testContractSignatureRepository(string $name, callable $callback): void
{
    global $passed, $failed;

    try {
        $callback();
        $passed++;
        echo "[PASS] {$name}" . PHP_EOL;
    } catch (Throwable $e) {
        $failed++;
        echo "[FAIL] {$name}: {$e->getMessage()}" . PHP_EOL;
    }
}

function expectContractSignatureRepository(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$repository = new WpdbContractSignatureRepository($wpdb);

$contractTable = $wpdb->prefix . 'zs_contracts';
$signatureTable = $wpdb->prefix . 'zs_contract_signatures';

$contractId = null;
$applicantSignatureId = null;
$zamansaniSignatureId = null;

$unique = str_replace('.', '', uniqid('', true));
$contractNumber = 'TEST-' . $unique;
$hash = hash('sha256', 'Test contract content');
$signedAt = current_time('mysql');

try {
    // Create a temporary contract record.
    $inserted = $wpdb->insert(
        $contractTable,
        [
            'application_id' => 1,
            'contract_number' => $contractNumber,
            'status' => 'sent',
            'contract_version' => '1.0',
            'contract_content' => 'Test contract content',
            'contract_hash' => $hash,
            'created_at' => current_time('mysql'),
            'sent_at' => current_time('mysql'),
        ]
    );

    if ($inserted === false) {
        throw new RuntimeException(
            'Failed to create test contract: ' . $wpdb->last_error
        );
    }

    $contractId = (int) $wpdb->insert_id;

    // 1. Save applicant signature.
    testContractSignatureRepository('Save applicant signature', function () use (
        $repository,
        $contractId,
        $hash,
        $signedAt,
        &$applicantSignatureId
    ) {
        $signature = ContractSignature::create(
            $contractId,
            ContractSignature::PARTY_APPLICANT,
            'Test Applicant',
            '1234567890',
            'contracts/signatures/test/applicant.png',
            $signedAt,
            '1.0',
            $hash
        );

        $applicantSignatureId = $repository->save($signature);

        expectContractSignatureRepository(
            $applicantSignatureId > 0,
            'Applicant signature ID must be positive.'
        );

        expectContractSignatureRepository(
            $signature->getId() === $applicantSignatureId,
            'Entity ID was not assigned after saving.'
        );
    });

    // 2. Find signature by ID.
    testContractSignatureRepository('Find signature by ID', function () use (
        $repository,
        &$applicantSignatureId
    ) {
        $signature = $repository->findById($applicantSignatureId);

        expectContractSignatureRepository(
            $signature !== null,
            'Applicant signature was not found.'
        );

        expectContractSignatureRepository(
            $signature->getSignerName() === 'Test Applicant',
            'Signer name does not match.'
        );

        expectContractSignatureRepository(
            $signature->getPartyRole() === ContractSignature::PARTY_APPLICANT,
            'Party role does not match.'
        );
    });

    // 3. Find signature by contract and role.
    testContractSignatureRepository('Find signature by contract and role', function () use (
        $repository,
        $contractId
    ) {
        $signature = $repository->findByContractAndRole(
            $contractId,
            ContractSignature::PARTY_APPLICANT
        );

        expectContractSignatureRepository(
            $signature !== null,
            'Signature was not found by contract and role.'
        );
    });

    // 4. Save ZamanSani representative signature.
    testContractSignatureRepository('Save ZamanSani representative signature', function () use (
        $repository,
        $contractId,
        $hash,
        $signedAt,
        &$zamansaniSignatureId
    ) {
        $signature = ContractSignature::create(
            $contractId,
            ContractSignature::PARTY_ZAMANSANI,
            'Test ZamanSani Representative',
            '9876543210',
            'contracts/signatures/test/zamansani.png',
            $signedAt,
            '1.0',
            $hash
        );

        $zamansaniSignatureId = $repository->save($signature);

        expectContractSignatureRepository(
            $zamansaniSignatureId > 0,
            'ZamanSani signature ID must be positive.'
        );
    });

    // 5. Find all signatures for a contract.
    testContractSignatureRepository('Find all signatures by contract ID', function () use (
        $repository,
        $contractId
    ) {
        $signatures = $repository->findByContractId($contractId);

        expectContractSignatureRepository(
            count($signatures) === 2,
            'Expected exactly two signatures.'
        );
    });

    // 6. Update an existing signature.
    testContractSignatureRepository('Update existing signature', function () use (
        $repository,
        &$applicantSignatureId
    ) {
        $signature = $repository->findById($applicantSignatureId);

        expectContractSignatureRepository(
            $signature !== null,
            'Signature was not found for update.'
        );

        $updatedSignature = ContractSignature::reconstitute(
            $signature->getId(),
            $signature->getContractId(),
            $signature->getPartyRole(),
            'Updated Test Applicant',
            $signature->getSignerIdentity(),
            $signature->getSignatureStorageKey(),
            $signature->getSignedAt(),
            $signature->getContractVersion(),
            $signature->getContractHash(),
            $signature->getIpAddress(),
            $signature->getUserAgent()
        );

        $savedId = $repository->save($updatedSignature);

        expectContractSignatureRepository(
            $savedId === $applicantSignatureId,
            'Update returned a different signature ID.'
        );

        $reloaded = $repository->findById($applicantSignatureId);

        expectContractSignatureRepository(
            $reloaded !== null
            && $reloaded->getSignerName() === 'Updated Test Applicant',
            'Signature was not updated correctly.'
        );
    });

    // 7. Reject duplicate signature for the same contract and role.
    testContractSignatureRepository('Reject duplicate signature for same party role', function () use (
        $repository,
        $contractId,
        $hash,
        $signedAt
    ) {
        $duplicate = ContractSignature::create(
            $contractId,
            ContractSignature::PARTY_APPLICANT,
            'Duplicate Applicant',
            '1111111111',
            'contracts/signatures/test/duplicate.png',
            $signedAt,
            '1.0',
            $hash
        );

        try {
            $repository->save($duplicate);

            throw new RuntimeException(
                'Duplicate signature was accepted.'
            );
        } catch (LogicException $e) {
            expectContractSignatureRepository(
                $e->getMessage() ===
                'A signature already exists for this contract and party role.',
                'Unexpected exception message.'
            );
        }
    });

    // 8. Return null for invalid ID.
    testContractSignatureRepository('Return null for invalid signature ID', function () use (
        $repository
    ) {
        expectContractSignatureRepository(
            $repository->findById(0) === null,
            'Expected null for invalid ID.'
        );
    });

    // 9. Return empty array for invalid contract ID.
    testContractSignatureRepository('Return empty array for invalid contract ID', function () use (
        $repository
    ) {
        expectContractSignatureRepository(
            $repository->findByContractId(0) === [],
            'Expected empty array for invalid contract ID.'
        );
    });

    // 10. Delete a signature.
    testContractSignatureRepository('Delete signature', function () use (
        $repository,
        &$zamansaniSignatureId
    ) {
        $deleted = $repository->delete($zamansaniSignatureId);

        expectContractSignatureRepository(
            $deleted,
            'Signature was not deleted.'
        );

        expectContractSignatureRepository(
            $repository->findById($zamansaniSignatureId) === null,
            'Deleted signature still exists.'
        );
    });

} finally {
    if ($contractId !== null) {
        $wpdb->delete(
            $signatureTable,
            ['contract_id' => $contractId],
            ['%d']
        );

        $wpdb->delete(
            $contractTable,
            ['id' => $contractId],
            ['%d']
        );
    }
}

echo PHP_EOL;
echo "Passed: {$passed}" . PHP_EOL;
echo "Failed: {$failed}" . PHP_EOL;

if ($failed > 0) {
    exit(1);
}
