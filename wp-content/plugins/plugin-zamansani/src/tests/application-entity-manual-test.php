<?php

declare(strict_types=1);

use ZamanSani\Admission\Admission\Domain\Application\Entities\Application;

$pluginRoot = dirname(__DIR__, 2);

// Define ABSPATH for standalone testing.
if (!defined('ABSPATH')) {
    define('ABSPATH', $pluginRoot . DIRECTORY_SEPARATOR);
}

// Load Composer autoloader.
require_once $pluginRoot . '/vendor/autoload.php';

$passed = 0;
$failed = 0;

/**
 * Test runner.
 */
$test = function (string $name, callable $callback) use (
    &$passed,
    &$failed
): void {
    try {
        $callback();

        echo "[PASS] {$name}" . PHP_EOL;
        $passed++;

    } catch (\Throwable $exception) {

        echo "[FAIL] {$name}: "
            . $exception->getMessage()
            . PHP_EOL;

        $failed++;
    }
};

// Test date.
$createdAt = new DateTimeImmutable('2026-12-18 10:00:00');

/*
|--------------------------------------------------------------------------
| Test 1: Create Draft
|--------------------------------------------------------------------------
*/

$test('Create draft application', function () use ($createdAt): void {

    $application = Application::createDraft(10, $createdAt);

    if (!$application instanceof Application) {
        throw new RuntimeException('Invalid Application instance.');
    }

});

/*
|--------------------------------------------------------------------------
| Test 2: Initial Status
|--------------------------------------------------------------------------
*/

$test('Initial status must be draft', function () use ($createdAt): void {

    $application = Application::createDraft(10, $createdAt);

    if ($application->getStatus() !== 'draft') {
        throw new RuntimeException('Initial status is incorrect.');
    }

});

/*
|--------------------------------------------------------------------------
| Test 3: Applicant ID
|--------------------------------------------------------------------------
*/

$test('Applicant ID is stored correctly', function () use ($createdAt): void {

    $application = Application::createDraft(10, $createdAt);

    if ($application->getApplicantId() !== 10) {
        throw new RuntimeException('Applicant ID is incorrect.');
    }

});

/*
|--------------------------------------------------------------------------
| Test 4: Initial ID
|--------------------------------------------------------------------------
*/

$test('New application has no database ID', function () use ($createdAt): void {

    $application = Application::createDraft(10, $createdAt);

    if ($application->getId() !== null) {
        throw new RuntimeException('Application ID must be null.');
    }

});

/*
|--------------------------------------------------------------------------
| Test 5: Submit Application
|--------------------------------------------------------------------------
*/

$test('Draft application can be submitted', function () use ($createdAt): void {

    $application = Application::createDraft(10, $createdAt);

    $submittedAt = new DateTimeImmutable('2026-12-18 11:00:00');

    $application->submit($submittedAt);

    if ($application->getStatus() !== 'submitted') {
        throw new RuntimeException('Application was not submitted.');
    }

    if ($application->getSubmittedAt() !== $submittedAt) {
        throw new RuntimeException('Submitted date is incorrect.');
    }

});

/*
|--------------------------------------------------------------------------
| Test 6: Prevent Double Submission
|--------------------------------------------------------------------------
*/

$test('Submitted application cannot be submitted again', function () use ($createdAt): void {

    $application = Application::createDraft(10, $createdAt);

    $application->submit(
        new DateTimeImmutable('2026-12-18 11:00:00')
    );

    try {

        $application->submit(
            new DateTimeImmutable('2026-12-18 12:00:00')
        );

    } catch (LogicException $exception) {
        return;
    }

    throw new RuntimeException('Second submission was allowed.');

});

/*
|--------------------------------------------------------------------------
| Test 7: Assign Database ID
|--------------------------------------------------------------------------
*/

$test('Assign database ID', function () use ($createdAt): void {

    $application = Application::createDraft(10, $createdAt);

    $application->assignId(125);

    if ($application->getId() !== 125) {
        throw new RuntimeException('Database ID was not assigned.');
    }

});

/*
|--------------------------------------------------------------------------
| Test 8: Prevent ID Reassignment
|--------------------------------------------------------------------------
*/

$test('Database ID cannot be assigned twice', function () use ($createdAt): void {

    $application = Application::createDraft(10, $createdAt);

    $application->assignId(125);

    try {

        $application->assignId(126);

    } catch (LogicException $exception) {
        return;
    }

    throw new RuntimeException('ID reassignment was allowed.');

});

/*
|--------------------------------------------------------------------------
| Test 9: Invalid Applicant ID
|--------------------------------------------------------------------------
*/

$test('Invalid applicant ID is rejected', function () use ($createdAt): void {

    try {

        Application::createDraft(0, $createdAt);

    } catch (InvalidArgumentException $exception) {
        return;
    }

    throw new RuntimeException('Invalid applicant ID was accepted.');

});

/*
|--------------------------------------------------------------------------
| Test 10: Invalid Database ID
|--------------------------------------------------------------------------
*/

$test('Invalid database ID is rejected', function () use ($createdAt): void {

    $application = Application::createDraft(10, $createdAt);

    try {

        $application->assignId(0);

    } catch (InvalidArgumentException $exception) {
        return;
    }

    throw new RuntimeException('Invalid database ID was accepted.');

});

/*
|--------------------------------------------------------------------------
| Test Results
|--------------------------------------------------------------------------
*/

echo PHP_EOL;

echo "Passed: {$passed}" . PHP_EOL;
echo "Failed: {$failed}" . PHP_EOL;

if ($failed > 0) {
    exit(1);
}

echo PHP_EOL . "All Application Entity tests passed!" . PHP_EOL;
