`<?php
require_once dirname(__DIR__, 5) . '/wp-load.php';
use ZamanSani\Admission\Admission\Domain\Application\Entities\Application;

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

$passed = 0;
$failed = 0;

function testApplication(string $name, callable $test): void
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

function assertApplication(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$createdAt = new DateTimeImmutable('2026-12-25 10:00:00');
$submittedAt = new DateTimeImmutable('2026-12-25 11:00:00');

// 1. Create draft application
testApplication('Create draft application', function () use ($createdAt) {
    $application = Application::createDraft(1, $createdAt);

    assertApplication(
        $application->getId() === null,
        'New application ID must be null.'
    );

    assertApplication(
        $application->getApplicantId() === 1,
        'Applicant ID is incorrect.'
    );

    assertApplication(
        $application->getStatus() === 'draft',
        'Initial status must be draft.'
    );

    assertApplication(
        $application->getCreatedAt() === $createdAt,
        'Creation date is incorrect.'
    );

    assertApplication(
        $application->getSubmittedAt() === null,
        'Submitted date must initially be null.'
    );
});

// 2. Reject invalid applicant ID
testApplication('Reject invalid applicant ID', function () use ($createdAt) {
    try {
        Application::createDraft(0, $createdAt);
        throw new RuntimeException('Invalid applicant ID was accepted.');
    } catch (InvalidArgumentException $e) {
        assertApplication(
            $e->getMessage() === 'Applicant ID must be greater than zero.',
            'Unexpected exception message.'
        );
    }
});

// 3. Submit draft application
testApplication('Submit draft application', function () use ($createdAt, $submittedAt) {
    $application = Application::createDraft(1, $createdAt);

    $application->submit($submittedAt, 'ZS-2026-0001');
    assertApplication(
        $application->getStatus() === 'submitted',
        'Application status was not updated.'
    );

    assertApplication(
        $application->getSubmittedAt() === $submittedAt,
        'Submission date is incorrect.'
    );
});

// 4. Reject submitting application twice
testApplication('Reject submitting application twice', function () use ($createdAt, $submittedAt) {
    $application = Application::createDraft(1, $createdAt);

    $application->submit($submittedAt);

    try {
        $application->submit($submittedAt);
        throw new RuntimeException('Second submission was accepted.');
    } catch (LogicException $e) {
        assertApplication(
            $e->getMessage() === 'Only draft applications can be submitted.',
            'Unexpected exception message.'
        );
    }
});

// 5. Reject submission before creation date
testApplication('Reject submission before creation date', function () use ($createdAt) {
    $application = Application::createDraft(1, $createdAt);

    $earlierDate = new DateTimeImmutable('2026-12-25 09:00:00');

    try {
        $application->submit($earlierDate);
        throw new RuntimeException('Earlier submission date was accepted.');
    } catch (InvalidArgumentException $e) {
        assertApplication(
            $e->getMessage() === 'Submission date cannot be earlier than creation date.',
            'Unexpected exception message.'
        );
    }
});

// 6. Assign database ID
testApplication('Assign application ID', function () use ($createdAt) {
    $application = Application::createDraft(1, $createdAt);

    $application->assignId(100);

    assertApplication(
        $application->getId() === 100,
        'Application ID was not assigned correctly.'
    );
});

// 7. Reject invalid database ID
testApplication('Reject invalid application ID', function () use ($createdAt) {
    $application = Application::createDraft(1, $createdAt);

    try {
        $application->assignId(0);
        throw new RuntimeException('Invalid application ID was accepted.');
    } catch (InvalidArgumentException $e) {
        assertApplication(
            $e->getMessage() === 'Application ID must be greater than zero.',
            'Unexpected exception message.'
        );
    }
});

// 8. Reject assigning ID twice
testApplication('Reject assigning application ID twice', function () use ($createdAt) {
    $application = Application::createDraft(1, $createdAt);

    $application->assignId(100);

    try {
        $application->assignId(200);
        throw new RuntimeException('Second ID assignment was accepted.');
    } catch (LogicException $e) {
        assertApplication(
            $e->getMessage() === 'Application ID has already been assigned.',
            'Unexpected exception message.'
        );
    }
});

// Test 9: Application number is empty in draft
$application = Application::createDraft(
    1,
    new DateTimeImmutable('2026-12-25 10:00:00')
);

// 9. Application number is empty in draft
testApplication('Application number is empty in draft', function () use ($createdAt) {
    $application = Application::createDraft(1, $createdAt);

    assertApplication(
        $application->getApplicationNumber() === '',
        'Application number must be empty in draft.'
    );
});

// 10. Update applicant role
testApplication('Update applicant role', function () use ($createdAt) {
    $application = Application::createDraft(1, $createdAt);

    $updatedAt = new DateTimeImmutable('2026-12-25 11:00:00');

    $application->updateApplicantRole('مدیر فروش', $updatedAt);

    assertApplication(
        $application->getApplicantRole() === 'مدیر فروش',
        'Applicant role is incorrect.'
    );

    assertApplication(
        $application->getUpdatedAt() === $updatedAt,
        'Updated date is incorrect.'
    );
});

// 11. Reject update before creation date
testApplication('Reject update before creation date', function () use ($createdAt) {
    $application = Application::createDraft(1, $createdAt);

    try {
        $application->updateApplicantRole(
            'مدیرعامل',
            new DateTimeImmutable('2026-12-24 10:00:00')
        );

        throw new RuntimeException('Invalid update date was accepted.');
    } catch (InvalidArgumentException $e) {
        assertApplication(
            $e->getMessage() === 'Update date cannot be earlier than creation date.',
            'Unexpected exception message.'
        );
    }
});

// 12. Reject updating submitted application
testApplication('Reject updating submitted application', function () use ($createdAt, $submittedAt) {
    $application = Application::createDraft(1, $createdAt);
    $application->submit($submittedAt);

    try {
        $application->updateApplicantRole(
            'مدیرعامل',
            new DateTimeImmutable('2026-12-25 12:00:00')
        );

        throw new RuntimeException('Submitted application was updated.');
    } catch (LogicException $e) {
        assertApplication(
            $e->getMessage() === 'Only draft applications can be updated.',
            'Unexpected exception message.'
        );
    }
});

// 13. Assign application number
testApplication('Assign application number', function () use ($createdAt, $submittedAt) {
    $application = Application::createDraft(1, $createdAt);
    $application->submit($submittedAt);

    $application->assignApplicationNumber('ZS-2026-0001');

    assertApplication(
        $application->getApplicationNumber() === 'ZS-2026-0001',
        'Application number is incorrect.'
    );
});

// 14. Reject assigning empty application number
testApplication('Reject empty application number', function () use ($createdAt, $submittedAt) {
    $application = Application::createDraft(1, $createdAt);
    $application->submit($submittedAt);

    try {
        $application->assignApplicationNumber('   ');

        throw new RuntimeException('Empty application number was accepted.');
    } catch (InvalidArgumentException $e) {
        assertApplication(
            $e->getMessage() === 'Application number cannot be empty.',
            'Unexpected exception message.'
        );
    }
});

// 15. Reject assigning application number twice
testApplication('Reject assigning application number twice', function () use ($createdAt, $submittedAt) {
    $application = Application::createDraft(1, $createdAt);
    $application->submit($submittedAt);

    $application->assignApplicationNumber('ZS-2026-0001');

    try {
        $application->assignApplicationNumber('ZS-2026-0002');

        throw new RuntimeException('Application number was assigned twice.');
    } catch (LogicException $e) {
        assertApplication(
            $e->getMessage() === 'Application number has already been assigned.',
            'Unexpected exception message.'
        );
    }
});
echo PHP_EOL;
echo "Passed: {$passed}" . PHP_EOL;
echo "Failed: {$failed}" . PHP_EOL;

if ($failed > 0) {
    exit(1);
}
