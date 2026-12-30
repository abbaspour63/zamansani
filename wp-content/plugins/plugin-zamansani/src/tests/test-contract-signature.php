<?php
declare(strict_types=1);
require_once dirname(__DIR__, 5) . '/wp-load.php';
require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

use ZamanSani\Admission\Admission\Domain\Contract\Entities\ContractSignature;
$passed = 0;
$failed = 0;

function testContractSignature(string $name, callable $test): void
{
    global $passed, $failed;

    try {
        $test();
        echo "[PASS] {$name}" . PHP_EOL;
        $passed++;
    } catch (Throwable $e) {
        echo "[FAIL] {$name}: {$e->getMessage()}" . PHP_EOL;
        $failed++;
    }
}

function assertContractSignature(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$hash = hash('sha256', 'ZamanSani contract content');
$signedAt = '2026-12-30 10:00:00';

// 1. Create applicant signature
testContractSignature('Create applicant signature', function () use ($hash, $signedAt) {
    $signature = ContractSignature::create(
        10,
        ContractSignature::PARTY_APPLICANT,
        'Ali Ahmadi',
        '1234567890',
        'contracts/signatures/10/applicant.png',
        $signedAt,
        '1.0',
        $hash
    );

    assertContractSignature($signature->getId() === null, 'New signature ID must be null.');
    assertContractSignature($signature->getContractId() === 10, 'Contract ID is incorrect.');
    assertContractSignature(
        $signature->getPartyRole() === ContractSignature::PARTY_APPLICANT,
        'Party role is incorrect.'
    );
    assertContractSignature($signature->getSignerName() === 'Ali Ahmadi', 'Signer name is incorrect.');
    assertContractSignature($signature->getSignerIdentity() === '1234567890', 'Signer identity is incorrect.');
    assertContractSignature(
        $signature->getSignatureStorageKey() === 'contracts/signatures/10/applicant.png',
        'Storage key is incorrect.'
    );
    assertContractSignature($signature->getSignedAt() === $signedAt, 'Signing date is incorrect.');
    assertContractSignature($signature->getContractVersion() === '1.0', 'Contract version is incorrect.');
    assertContractSignature($signature->getContractHash() === $hash, 'Contract hash is incorrect.');
});

// 2. Create ZamanSani representative signature
testContractSignature('Create ZamanSani representative signature', function () use ($hash, $signedAt) {
    $signature = ContractSignature::create(
        10,
        ContractSignature::PARTY_ZAMANSANI,
        'Reza Karimi',
        '9876543210',
        'contracts/signatures/10/zamansani.png',
        $signedAt,
        '1.0',
        $hash
    );

    assertContractSignature(
        $signature->getPartyRole() === ContractSignature::PARTY_ZAMANSANI,
        'ZamanSani party role is incorrect.'
    );
});

// 3. Trim signer information
testContractSignature('Trim signer information', function () use ($hash, $signedAt) {
    $signature = ContractSignature::create(
        10,
        ContractSignature::PARTY_APPLICANT,
        '  Ali Ahmadi  ',
        '  1234567890  ',
        '  signatures/applicant.png  ',
        $signedAt,
        '1.0',
        $hash
    );

    assertContractSignature($signature->getSignerName() === 'Ali Ahmadi', 'Signer name was not trimmed.');
    assertContractSignature($signature->getSignerIdentity() === '1234567890', 'Identity was not trimmed.');
    assertContractSignature(
        $signature->getSignatureStorageKey() === 'signatures/applicant.png',
        'Storage key was not trimmed.'
    );
});

// 4. Normalize contract hash
testContractSignature('Normalize contract hash', function () use ($signedAt) {
    $signature = ContractSignature::create(
        10,
        ContractSignature::PARTY_APPLICANT,
        'Ali Ahmadi',
        '1234567890',
        'signatures/applicant.png',
        $signedAt,
        '1.0',
        strtoupper(hash('sha256', 'contract'))
    );

    assertContractSignature(
        $signature->getContractHash() === hash('sha256', 'contract'),
        'Contract hash was not normalized.'
    );
});

// 5. Reject invalid contract ID
testContractSignature('Reject invalid contract ID', function () use ($hash, $signedAt) {
    try {
        ContractSignature::create(
            0,
            ContractSignature::PARTY_APPLICANT,
            'Ali Ahmadi',
            '1234567890',
            'signatures/applicant.png',
            $signedAt,
            '1.0',
            $hash
        );

        throw new RuntimeException('Invalid contract ID was accepted.');
    } catch (InvalidArgumentException $e) {
        assertContractSignature(
            $e->getMessage() === 'Invalid contract ID.',
            'Unexpected exception message.'
        );
    }
});

// 6. Reject invalid party role
testContractSignature('Reject invalid party role', function () use ($hash, $signedAt) {
    try {
        ContractSignature::create(
            10,
            'unknown',
            'Ali Ahmadi',
            '1234567890',
            'signatures/applicant.png',
            $signedAt,
            '1.0',
            $hash
        );

        throw new RuntimeException('Invalid party role was accepted.');
    } catch (InvalidArgumentException $e) {
        assertContractSignature(
            $e->getMessage() === 'Invalid signer role.',
            'Unexpected exception message.'
        );
    }
});

// 7. Reject empty signer name
testContractSignature('Reject empty signer name', function () use ($hash, $signedAt) {
    try {
        ContractSignature::create(
            10,
            ContractSignature::PARTY_APPLICANT,
            '   ',
            '1234567890',
            'signatures/applicant.png',
            $signedAt,
            '1.0',
            $hash
        );

        throw new RuntimeException('Empty signer name was accepted.');
    } catch (InvalidArgumentException $e) {
        assertContractSignature(
            $e->getMessage() === 'Signer name is required.',
            'Unexpected exception message.'
        );
    }
});

// 8. Reject empty signer identity
testContractSignature('Reject empty signer identity', function () use ($hash, $signedAt) {
    try {
        ContractSignature::create(
            10,
            ContractSignature::PARTY_APPLICANT,
            'Ali Ahmadi',
            '   ',
            'signatures/applicant.png',
            $signedAt,
            '1.0',
            $hash
        );

        throw new RuntimeException('Empty signer identity was accepted.');
    } catch (InvalidArgumentException $e) {
        assertContractSignature(
            $e->getMessage() === 'Signer identity is required.',
            'Unexpected exception message.'
        );
    }
});

// 9. Reject empty signature storage key
testContractSignature('Reject empty signature storage key', function () use ($hash, $signedAt) {
    try {
        ContractSignature::create(
            10,
            ContractSignature::PARTY_APPLICANT,
            'Ali Ahmadi',
            '1234567890',
            '   ',
            $signedAt,
            '1.0',
            $hash
        );

        throw new RuntimeException('Empty storage key was accepted.');
    } catch (InvalidArgumentException $e) {
        assertContractSignature(
            $e->getMessage() === 'Signature storage key is required.',
            'Unexpected exception message.'
        );
    }
});

// 10. Reject invalid contract hash
testContractSignature('Reject invalid contract hash', function () use ($signedAt) {
    try {
        ContractSignature::create(
            10,
            ContractSignature::PARTY_APPLICANT,
            'Ali Ahmadi',
            '1234567890',
            'signatures/applicant.png',
            $signedAt,
            '1.0',
            'invalid-hash'
        );

        throw new RuntimeException('Invalid contract hash was accepted.');
    } catch (InvalidArgumentException $e) {
        assertContractSignature(
            $e->getMessage() === 'Invalid contract hash.',
            'Unexpected exception message.'
        );
    }
});

// 11. Assign database ID
testContractSignature('Assign signature ID', function () use ($hash, $signedAt) {
    $signature = ContractSignature::create(
        10,
        ContractSignature::PARTY_APPLICANT,
        'Ali Ahmadi',
        '1234567890',
        'signatures/applicant.png',
        $signedAt,
        '1.0',
        $hash
    );

    $signature->assignId(100);

    assertContractSignature($signature->getId() === 100, 'Signature ID was not assigned correctly.');
});

// 12. Reject invalid database ID
testContractSignature('Reject invalid signature ID', function () use ($hash, $signedAt) {
    $signature = ContractSignature::create(
        10,
        ContractSignature::PARTY_APPLICANT,
        'Ali Ahmadi',
        '1234567890',
        'signatures/applicant.png',
        $signedAt,
        '1.0',
        $hash
    );

    try {
        $signature->assignId(0);
        throw new RuntimeException('Invalid signature ID was accepted.');
    } catch (LogicException $e) {
        assertContractSignature(
            $e->getMessage() === 'Signature ID cannot be assigned.',
            'Unexpected exception message.'
        );
    }
});

// 13. Reject assigning ID twice
testContractSignature('Reject assigning signature ID twice', function () use ($hash, $signedAt) {
    $signature = ContractSignature::create(
        10,
        ContractSignature::PARTY_APPLICANT,
        'Ali Ahmadi',
        '1234567890',
        'signatures/applicant.png',
        $signedAt,
        '1.0',
        $hash
    );

    $signature->assignId(100);

    try {
        $signature->assignId(200);
        throw new RuntimeException('Second ID assignment was accepted.');
    } catch (LogicException $e) {
        assertContractSignature(
            $e->getMessage() === 'Signature ID cannot be assigned.',
            'Unexpected exception message.'
        );
    }
});

// 14. Reconstitute signature from database
testContractSignature('Reconstitute signature from database', function () use ($hash, $signedAt) {
    $signature = ContractSignature::reconstitute(
        100,
        10,
        ContractSignature::PARTY_APPLICANT,
        'Ali Ahmadi',
        '1234567890',
        'signatures/applicant.png',
        $signedAt,
        '1.0',
        $hash,
        '127.0.0.1',
        'Test Browser'
    );

    assertContractSignature($signature->getId() === 100, 'Reconstituted ID is incorrect.');
    assertContractSignature($signature->getContractId() === 10, 'Reconstituted contract ID is incorrect.');
    assertContractSignature($signature->getIpAddress() === '127.0.0.1', 'IP address is incorrect.');
    assertContractSignature($signature->getUserAgent() === 'Test Browser', 'User agent is incorrect.');
});

echo PHP_EOL;
echo "Passed: {$passed}" . PHP_EOL;
echo "Failed: {$failed}" . PHP_EOL;

if ($failed > 0) {
    exit(1);
}
