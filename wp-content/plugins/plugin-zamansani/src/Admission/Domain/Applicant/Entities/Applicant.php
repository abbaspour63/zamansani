<?php

namespace ZamanSani\Admission\Admission\Domain\Applicant\Entities;

defined('ABSPATH') || exit;

final class Applicant
{
    private ?int $id = null;
    
    private string $applicantType;
    private string $fullName;
    private string $nationalId;
    private string $mobile;
    private ?string $address;
    private ?string $postalCode;
    private string $position = '';

    // Company details
    private ?string $companyType = null;
    private ?string $companyName = null;
    private ?string $companyNationalId = null;
    private ?string $companyRegistrationNumber = null;
    private ?string $companyAddress = null;
    private ?string $companyPhone = null;

    // CEO details
    private ?string $ceoName = null;
    private ?string $ceoNationalId = null;
    private ?string $ceoMobile = null;
    private ?string $ceoAddress = null;
    private ?string $ceoPostalCode = null;

    // Legal representative
    private ?string $legalRepresentativeName = null;
    private ?string $legalRepresentativeNationalId = null;
    private ?string $legalRepresentativeMobile = null;

    private ?string $correspondenceEmail = null;

    private function __construct(
        string $applicantType,
        string $fullName,
        string $nationalId,
        string $mobile,
        ?string $address,
        ?string $postalCode,

        array $details
    ) {
        $applicantType = strtolower(trim($applicantType));

        if (!in_array($applicantType, ['person', 'company'], true)) {
            throw new \InvalidArgumentException('Invalid applicant type.');
        }

        if (trim($fullName) === '') {
            throw new \InvalidArgumentException('Applicant name is required.');
        }

        if (trim($nationalId) === '') {
            throw new \InvalidArgumentException('National ID is required.');
        }

        if (trim($mobile) === '') {
            throw new \InvalidArgumentException('Mobile number is required.');
        }

        $this->applicantType = $applicantType;
        $this->fullName = trim($fullName);
        $this->nationalId = trim($nationalId);
        $this->mobile = trim($mobile);
        $this->address = self::normalize($address);
        $this->postalCode = self::normalize($postalCode);
        $this->position = self::detail($details, 'position') ?? '';

        $this->companyType = self::detail($details, 'company_type');
        $this->companyName = self::detail($details, 'company_name');
        $this->companyNationalId = self::detail($details, 'company_national_id');
        $this->companyRegistrationNumber = self::detail($details, 'company_registration_number');
        $this->companyAddress = self::detail($details, 'company_address');
        $this->companyPhone = self::detail($details, 'company_phone');

        $this->ceoName = self::detail($details, 'ceo_name');
        $this->ceoNationalId = self::detail($details, 'ceo_national_id');
        $this->ceoMobile = self::detail($details, 'ceo_mobile');
        $this->ceoAddress = self::detail($details, 'ceo_address');
        $this->ceoPostalCode = self::detail($details, 'ceo_postal_code');

        $this->legalRepresentativeName = self::detail($details, 'legal_representative_name');
        $this->legalRepresentativeNationalId = self::detail($details, 'legal_representative_national_id');
        $this->legalRepresentativeMobile = self::detail($details, 'legal_representative_mobile');

        $this->correspondenceEmail = self::email($details, 'correspondence_email');
    }

    public static function create(
        string $applicantType,
        string $fullName,
        string $nationalId,
        string $mobile,
        ?string $address = null,
        ?string $postalCode = null,

        array $details = []
    ): self {
        return new self(
            $applicantType,
            $fullName,
            $nationalId,
            $mobile,
            $address,
            $postalCode,
            $details
        );
    }
    public function updateBasicInfo(
        string $fullName,
        string $nationalId,
        string $mobile,
        ?string $address,
        ?string $postalCode
    ): void {
        if (trim($fullName) === '') {
            throw new \InvalidArgumentException('Applicant name is required.');
        }

        if (trim($nationalId) === '') {
            throw new \InvalidArgumentException('National ID is required.');
        }

        if (trim($mobile) === '') {
            throw new \InvalidArgumentException('Mobile number is required.');
        }


        $this->fullName = trim($fullName);
        $this->nationalId = trim($nationalId);
        $this->mobile = trim($mobile);
        $this->address = self::normalize($address);
        $this->postalCode = self::normalize($postalCode);
    }

    public function updateCompanyInfo(
        string $companyType,
        string $companyName,
        string $companyNationalId,
        string $companyRegistrationNumber,
        ?string $companyAddress,
        ?string $companyPhone
    ): void {
        if ($this->applicantType !== 'company') {
            throw new \LogicException(
                'Company information can only be updated for company applicants.'
            );
        }

        if (trim($companyName) === '') {
            throw new \InvalidArgumentException('Company name is required.');
        }

        $this->companyType = self::normalize($companyType);
        $this->companyName = self::normalize($companyName);
        $this->companyNationalId = self::normalize($companyNationalId);
        $this->companyRegistrationNumber = self::normalize($companyRegistrationNumber);
        $this->companyAddress = self::normalize($companyAddress);
        $this->companyPhone = self::normalize($companyPhone);
    }
    public function updateCeoInfo(
    string $ceoName,
    string $ceoNationalId,
    string $ceoMobile,
    ?string $ceoAddress,
    ?string $ceoPostalCode
): void {

    if ($this->applicantType !== 'company') {
        throw new \LogicException(
            'CEO information can only be updated for company applicants.'
        );
    }

    $ceoName = self::normalize($ceoName);
    $ceoNationalId = self::normalize($ceoNationalId);
    $ceoMobile = self::normalize($ceoMobile);

    if ($ceoName === null) {
        throw new \InvalidArgumentException('CEO name is required.');
    }

    if ($ceoNationalId === null) {
        throw new \InvalidArgumentException('CEO national ID is required.');
    }

    if ($ceoMobile === null) {
        throw new \InvalidArgumentException('CEO mobile number is required.');
    }

    $this->ceoName = $ceoName;
    $this->ceoNationalId = $ceoNationalId;
    $this->ceoMobile = $ceoMobile;
    $this->ceoAddress = self::normalize($ceoAddress);
    $this->ceoPostalCode = self::normalize($ceoPostalCode);
}

public function updatePosition(string $position): void
{
    $this->position = trim($position);
}
public function updateLegalRepresentativeInfo(
    string $name,
    string $nationalId,
    string $mobile
): void {

    if ($this->applicantType !== 'company') {
        throw new \LogicException(
            'Legal representative information can only be updated for company applicants.'
        );
    }

    $name = self::normalize($name);
    $nationalId = self::normalize($nationalId);
    $mobile = self::normalize($mobile);

    if ($name === null) {
        throw new \InvalidArgumentException(
            'Legal representative name is required.'
        );
    }

    if ($nationalId === null) {
        throw new \InvalidArgumentException(
            'Legal representative national ID is required.'
        );
    }

    if ($mobile === null) {
        throw new \InvalidArgumentException(
            'Legal representative mobile is required.'
        );
    }

    $this->legalRepresentativeName = $name;
    $this->legalRepresentativeNationalId = $nationalId;
    $this->legalRepresentativeMobile = $mobile;
}


public function updateCorrespondenceEmail(?string $email): void
{
    $email = self::normalize($email);

    if (
        $email !== null &&
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        throw new \InvalidArgumentException(
            'Invalid correspondence email.'
        );
    }

    $this->correspondenceEmail = $email;
}

    private static function normalize(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        return trim($value);
    }

    private static function detail(array $details, string $key): ?string
    {
        $value = $details[$key] ?? null;

        if (!is_string($value)) {
            return null;
        }

        return self::normalize($value);
    }
    private static function email(array $details, string $key): ?string
    {
        $value = self::detail($details, $key);

        if ($value === null) {
            return null;
        }

        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid correspondence email.');
        }

        return $value;
    }

    public function assignId(int $id): void
    {
        if ($id <= 0) {
            throw new \InvalidArgumentException('Applicant ID must be positive.');
        }

        if ($this->id !== null) {
            throw new \LogicException('Applicant ID has already been assigned.');
        }

        $this->id = $id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getApplicantType(): string
    {
        return $this->applicantType;
    }
    public function getFullName(): string
    {
        return $this->fullName;
    }
    public function getNationalId(): string
    {
        return $this->nationalId;
    }
    public function getMobile(): string
    {
        return $this->mobile;
    }
    public function getAddress(): ?string
    {
        return $this->address;
    }
    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }
    public function getPosition(): string
{
    return $this->position;
}

    public function getCompanyType(): ?string
    {
        return $this->companyType;
    }
    public function getCompanyName(): ?string
    {
        return $this->companyName;
    }
    public function getCompanyNationalId(): ?string
    {
        return $this->companyNationalId;
    }
    public function getCompanyRegistrationNumber(): ?string
    {
        return $this->companyRegistrationNumber;
    }
    public function getCompanyAddress(): ?string
    {
        return $this->companyAddress;
    }
    public function getCompanyPhone(): ?string
    {
        return $this->companyPhone;
    }

    public function getCeoName(): ?string
    {
        return $this->ceoName;
    }
    public function getCeoNationalId(): ?string
    {
        return $this->ceoNationalId;
    }
    public function getCeoMobile(): ?string
    {
        return $this->ceoMobile;
    }
    public function getCeoAddress(): ?string
    {
        return $this->ceoAddress;
    }
    public function getCeoPostalCode(): ?string
    {
        return $this->ceoPostalCode;
    }

    public function getLegalRepresentativeName(): ?string
    {
        return $this->legalRepresentativeName;
    }
    public function getLegalRepresentativeNationalId(): ?string
    {
        return $this->legalRepresentativeNationalId;
    }
    public function getLegalRepresentativeMobile(): ?string
    {
        return $this->legalRepresentativeMobile;
    }

    public function getCorrespondenceEmail(): ?string
    {
        return $this->correspondenceEmail;
    }
 


}
