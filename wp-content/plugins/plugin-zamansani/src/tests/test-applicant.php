<?php

use ZamanSani\Admission\Admission\Domain\Applicant\Entities\Applicant;

define('ABSPATH', true);

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

$passed = 0;
$failed = 0;

function test(string $name, callable $callback): void
{
    global $passed, $failed;

    try {
        $callback();
        $passed++;
        echo "[PASS] {$name}" . PHP_EOL;
    } catch (Throwable $exception) {
        $failed++;
        echo "[FAIL] {$name}: {$exception->getMessage()}" . PHP_EOL;
    }
}

function testThrows(
    string $name,
    string $expectedException,
    callable $callback
): void {
    global $passed, $failed;

    try {
        $callback();

        $failed++;
        echo "[FAIL] {$name}: Expected exception was not thrown." . PHP_EOL;

    } catch (Throwable $exception) {

        if ($exception instanceof $expectedException) {
            $passed++;
            echo "[PASS] {$name}" . PHP_EOL;
        } else {
            $failed++;
            echo "[FAIL] {$name}: Unexpected exception "
                . get_class($exception)
                . PHP_EOL;
        }
    }
}


function expect(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

test('Create individual applicant', function (): void {
    $applicant = Applicant::create(
        'person',
        'Ali Ahmadi',
        '1234567890',
        '09120000000'
    );

    expect($applicant->getApplicantType() === 'person', 'Invalid type');
    expect($applicant->getFullName() === 'Ali Ahmadi', 'Invalid name');
    expect($applicant->getId() === null, 'New ID must be null');
});

test('Create company applicant', function (): void {
    $applicant = Applicant::create(
        'company',
        'Ali Ahmadi',
        '1234567890',
        '09120000000'
    );

    expect($applicant->getApplicantType() === 'company', 'Invalid type');
});

testThrows(
    'Reject invalid applicant type',
    InvalidArgumentException::class,
    function (): void {
        Applicant::create(
            'invalid',
            'Ali Ahmadi',
            '1234567890',
            '09120000000'
        );
    }
);

testThrows(
    'Reject empty name',
    InvalidArgumentException::class,
    function (): void {
        Applicant::create('person', ' ', '1234567890', '09120000000');
    }
);
testThrows(
    'Reject empty national ID',
    InvalidArgumentException::class,
    function (): void {
        Applicant::create('person', 'Ali Ahmadi', ' ', '09120000000');
    }
);
testThrows(
    'Reject empty mobile',
    InvalidArgumentException::class,
    function (): void {
        Applicant::create('person', 'Ali Ahmadi', '1234567890', ' ');
    }
);
testThrows(
    'Reject invalid database ID',
    InvalidArgumentException::class,
    function (): void {
        $applicant = Applicant::create(
            'person',
            'Ali Ahmadi',
            '1234567890',
            '09120000000'
        );

        $applicant->assignId(0);
    }
);
testThrows(
    'Prevent assigning ID twice',
    LogicException::class,
    function (): void {
        $applicant = Applicant::create(
            'person',
            'Ali Ahmadi',
            '1234567890',
            '09120000000'
        );

        $applicant->assignId(10);
        $applicant->assignId(20);
    }
);

test('Create company applicant with company details', function (): void {
    $applicant = Applicant::create(
        'company',
        'Ali Ahmadi',
        '1234567890',
        '09120000000',
        null,
        null,
        [
            'company_type' => 'سهامی خاص',
            'company_name' => 'شرکت نمونه',
            'company_national_id' => '12345678901',
            'company_registration_number' => '45678',
            'ceo_name' => 'رضا احمدی',
            'ceo_national_id' => '1234567890',
            'ceo_mobile' => '09121111111',
            'correspondence_email' => 'info@example.com',
        ]
    );

    expect($applicant->getCompanyName() === 'شرکت نمونه', 'Company name mismatch');
    expect($applicant->getCompanyNationalId() === '12345678901', 'Company national ID mismatch');
    expect($applicant->getCeoName() === 'رضا احمدی', 'CEO name mismatch');
    expect($applicant->getCorrespondenceEmail() === 'info@example.com', 'Email mismatch');
});
test('Accept valid correspondence email', function (): void {

    $applicant = Applicant::create(
        'person',
        'Ali Ahmadi',
        '1234567890',
        '09123456789',
        null,
        null,
        [
            'correspondence_email' => 'ali@example.com'
        ]
    );

    expect(
        $applicant->getCorrespondenceEmail() === 'ali@example.com',
        'Valid email was not stored correctly'
    );
});


test('Accept empty correspondence email', function (): void {

    $applicant = Applicant::create(
        'person',
        'Ali Ahmadi',
        '1234567890',
        '09123456789'
    );

    expect(
        $applicant->getCorrespondenceEmail() === null,
        'Empty email must be null'
    );
});


testThrows(
    'Reject invalid correspondence email',
    InvalidArgumentException::class,
    function (): void {

        Applicant::create(
            'person',
            'Ali Ahmadi',
            '1234567890',
            '09123456789',
            null,
            null,
            [
                'correspondence_email' => 'invalid-email'
            ]
        );

    }
);
test('Update applicant basic information', function () {
    $applicant = Applicant::create(
        'person',
        'Ali Ahmadi',
        '1234567890',
        '09120000000'
    );

    $applicant->updateBasicInfo(
        'Reza Ahmadi',
        '9876543210',
        '09170000000',
        'Shiraz',
        '7180000000'
    );

    expect(
        $applicant->getFullName() === 'Reza Ahmadi',
        'Full name was not updated.'
    );

    expect(
        $applicant->getNationalId() === '9876543210',
        'National ID was not updated.'
    );

    expect(
        $applicant->getMobile() === '09170000000',
        'Mobile was not updated.'
    );
});

testThrows(
    'Reject empty name during update',
    InvalidArgumentException::class,
    function () {
        $applicant = Applicant::create(
            'person',
            'Ali Ahmadi',
            '1234567890',
            '09120000000'
        );

        $applicant->updateBasicInfo(
            '',
            '9876543210',
            '09170000000',
            null,
            null
        );
    }
);

test('Update company information', function () {
    $applicant = Applicant::create(
        'company',
        'Company Applicant',
        '1234567890',
        '09120000000'
    );

    $applicant->updateCompanyInfo(
        'private',
        'ZamanSani Company',
        '12345678901',
        '12345',
        'Shiraz',
        '07112345678'
    );

    expect(
        $applicant->getCompanyName() === 'ZamanSani Company',
        'Company name was not updated.'
    );

    expect(
        $applicant->getCompanyType() === 'private',
        'Company type was not updated.'
    );

    expect(
        $applicant->getCompanyNationalId() === '12345678901',
        'Company national ID was not updated.'
    );
});

testThrows(
    'Reject company information update for person',
    LogicException::class,
    function () {
        $applicant = Applicant::create(
            'person',
            'Ali Ahmadi',
            '1234567890',
            '09120000000'
        );

        $applicant->updateCompanyInfo(
            'private',
            'ZamanSani Company',
            '12345678901',
            '12345',
            null,
            null
        );
    }
);
test('Update company information', function () {

    $applicant = Applicant::create(
        'company',
        'Test Applicant',
        '1234567890',
        '09123456789'
    );

    $applicant->updateCompanyInfo(
        'private',
        'Zaman Sani Company',
        '9876543210',
        'REG-12345',
        'Shiraz',
        '07112345678'
    );

    expect(
        $applicant->getCompanyName() === 'Zaman Sani Company',
        'Company name should be updated.'
    );

    expect(
        $applicant->getCompanyType() === 'private',
        'Company type should be updated.'
    );

    expect(
        $applicant->getCompanyNationalId() === '9876543210',
        'Company national ID should be updated.'
    );
});
testThrows(
    'Reject company information update for person',
    LogicException::class,
    function () {

        $applicant = Applicant::create(
            'person',
            'Test Person',
            '1234567890',
            '09123456789'
        );

        $applicant->updateCompanyInfo(
            'private',
            'Test Company',
            '9876543210',
            'REG-12345',
            null,
            null
        );
    }
);
test('Update CEO information', function () {

    $applicant = Applicant::create(
        'company',
        'Zaman Sani',
        '1234567890',
        '09123456789'
    );

    $applicant->updateCeoInfo(
        'Ali Ahmadi',
        '9876543210',
        '09121112222',
        'Shiraz',
        '7187654321'
    );

    expect(
        $applicant->getCeoName() === 'Ali Ahmadi',
        'CEO name should be updated.'
    );

    expect(
        $applicant->getCeoNationalId() === '9876543210',
        'CEO national ID should be updated.'
    );

    expect(
        $applicant->getCeoMobile() === '09121112222',
        'CEO mobile should be updated.'
    );

    expect(
        $applicant->getCeoAddress() === 'Shiraz',
        'CEO address should be updated.'
    );
});
testThrows(
    'Reject CEO information update for person',
    LogicException::class,
    function () {

        $applicant = Applicant::create(
            'person',
            'Ali Ahmadi',
            '1234567890',
            '09123456789'
        );

        $applicant->updateCeoInfo(
            'Reza Ahmadi',
            '9876543210',
            '09121112222',
            null,
            null
        );
    }
);
test('Update legal representative information', function () {

    $applicant = Applicant::create(
        'company',
        'Zaman Sani',
        '1234567890',
        '09123456789'
    );

    $applicant->updateLegalRepresentativeInfo(
        'Reza Ahmadi',
        '9876543210',
        '09121112222'
    );

    expect(
        $applicant->getLegalRepresentativeName() === 'Reza Ahmadi',
        'Legal representative name should be updated.'
    );

    expect(
        $applicant->getLegalRepresentativeNationalId() === '9876543210',
        'Legal representative national ID should be updated.'
    );

    expect(
        $applicant->getLegalRepresentativeMobile() === '09121112222',
        'Legal representative mobile should be updated.'
    );
});
testThrows(
    'Reject legal representative update for person',
    LogicException::class,
    function () {

        $applicant = Applicant::create(
            'person',
            'Ali Ahmadi',
            '1234567890',
            '09123456789'
        );

        $applicant->updateLegalRepresentativeInfo(
            'Reza Ahmadi',
            '9876543210',
            '09121112222'
        );
    }
);
test('Update correspondence email', function () {

    $applicant = Applicant::create(
        'company',
        'Zaman Sani',
        '1234567890',
        '09123456789'
    );

    $applicant->updateCorrespondenceEmail('info@zamansani.ir');

    expect(
        $applicant->getCorrespondenceEmail() === 'info@zamansani.ir',
        'Correspondence email should be updated.'
    );
});
testThrows(
    'Reject invalid correspondence email',
    InvalidArgumentException::class,
    function () {

        $applicant = Applicant::create(
            'company',
            'Zaman Sani',
            '1234567890',
            '09123456789'
        );

        $applicant->updateCorrespondenceEmail('invalid-email');
    }
);
test('Clear correspondence email', function () {

    $applicant = Applicant::create(
        'company',
        'Zaman Sani',
        '1234567890',
        '09123456789',
        null,
        null,
        ['correspondence_email' => 'info@zamansani.ir']
    );

    $applicant->updateCorrespondenceEmail(null);

    expect(
        $applicant->getCorrespondenceEmail() === null,
        'Correspondence email should be cleared.'
    );
});
test('Create applicant with position', function () {
    $applicant = Applicant::create(
        'person',
        'علی رضایی',
        '1234567890',
        '09123456789',
        null,
        null,
        [
            'position' => 'مدیر فروش',
        ]
    );

    expect(
    $applicant->getPosition() === 'مدیر فروش',
    'Position was not stored correctly.'
);
});
test('Update applicant position', function () {
    $applicant = Applicant::create(
        'person',
        'علی رضایی',
        '1234567890',
        '09123456789'
    );

    $applicant->updatePosition(' مدیر بازاریابی ');

    expect(
    $applicant->getPosition() === 'مدیر بازاریابی',
    'Position was not updated correctly.'
);

});



echo PHP_EOL;
echo "Passed: {$passed}" . PHP_EOL;
echo "Failed: {$failed}" . PHP_EOL;

