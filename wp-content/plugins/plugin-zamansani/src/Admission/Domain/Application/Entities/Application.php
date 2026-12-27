<?php
namespace ZamanSani\Admission\Admission\Domain\Application\Entities;

defined('ABSPATH') || exit;

final class Application
{
    private const STATUS_DRAFT = 'draft';
    private const STATUS_SUBMITTED = 'submitted';

    private ?int $id;

    private int $applicantId;
    private string $applicationNumber = '';

private string $applicantRole = '';

private ?\DateTimeImmutable $updatedAt = null;

    private string $status;

    private \DateTimeImmutable $createdAt;

    private ?\DateTimeImmutable $submittedAt;

    private function __construct(
        int $applicantId,
        \DateTimeImmutable $createdAt
    ) {
        if ($applicantId <= 0) {
            throw new \InvalidArgumentException(
                'Applicant ID must be greater than zero.'
            );
        }

        $this->id = null;
        $this->applicantId = $applicantId;
        $this->applicationNumber = '';
$this->applicantRole = '';
$this->updatedAt = null;
        $this->status = self::STATUS_DRAFT;
        $this->createdAt = $createdAt;
        $this->submittedAt = null;
    }

    /**
     * Create a new draft application.
     */
    public static function createDraft(
        int $applicantId,
        \DateTimeImmutable $createdAt
    ): self {
        return new self($applicantId, $createdAt);
    }

    /**
     * Submit the application.
     */
    /**
     * Reconstitute an application from persistence.
     */
    public static function reconstitute(
        int $id,
        int $applicantId,
        string $applicationNumber,
        string $applicantRole,
        string $status,
        \DateTimeImmutable $createdAt,
        ?\DateTimeImmutable $updatedAt,
        ?\DateTimeImmutable $submittedAt
    ): self {
        if ($id <= 0 || $applicantId <= 0) {
            throw new \InvalidArgumentException(
                'Invalid application or applicant ID.'
            );
        }

        if (!in_array($status, [
            self::STATUS_DRAFT,
            self::STATUS_SUBMITTED
        ], true)) {
            throw new \InvalidArgumentException(
                'Invalid application status.'
            );
        }

        if ($updatedAt !== null && $updatedAt < $createdAt) {
            throw new \InvalidArgumentException(
                'Update date cannot be earlier than creation date.'
            );
        }

        if ($submittedAt !== null && $submittedAt < $createdAt) {
            throw new \InvalidArgumentException(
                'Submission date cannot be earlier than creation date.'
            );
        }

        if (
            $status === self::STATUS_SUBMITTED
            && $submittedAt === null
        ) {
            throw new \InvalidArgumentException(
                'Submitted application must have a submission date.'
            );
        }

        $application = new self($applicantId, $createdAt);

        $application->id = $id;
        $application->applicationNumber = $applicationNumber;
        $application->applicantRole = $applicantRole;
        $application->status = $status;
        $application->updatedAt = $updatedAt;
        $application->submittedAt = $submittedAt;

        return $application;
    }

public function submit(
    \DateTimeImmutable $submittedAt
): void {
    if ($this->status !== self::STATUS_DRAFT) {
        throw new \LogicException(
            'Only draft applications can be submitted.'
        );
    }

    if ($submittedAt < $this->createdAt) {
        throw new \InvalidArgumentException(
            'Submission date cannot be earlier than creation date.'
        );
    }

    $this->status = self::STATUS_SUBMITTED;
    $this->submittedAt = $submittedAt;
}


    /**
     * Assign database ID.
     */
    public function assignId(int $id): void
    {
        if ($id <= 0) {
            throw new \InvalidArgumentException(
                'Application ID must be greater than zero.'
            );
        }

        if ($this->id !== null) {
            throw new \LogicException(
                'Application ID has already been assigned.'
            );
        }

        $this->id = $id;
    }

    /**
 * Update the applicant's role in the company.
 */
public function updateApplicantRole(
    string $role,
    \DateTimeImmutable $updatedAt
): void {
    if ($this->status !== self::STATUS_DRAFT) {
        throw new \LogicException(
            'Only draft applications can be updated.'
        );
    }

    $role = trim($role);

    if ($updatedAt < $this->createdAt) {
        throw new \InvalidArgumentException(
            'Update date cannot be earlier than creation date.'
        );
    }

    $this->applicantRole = $role;
    $this->updatedAt = $updatedAt;
}

/**
 * Assign application number after submission.
 */
public function assignApplicationNumber(string $number): void
{
    if ($this->status !== self::STATUS_SUBMITTED) {
        throw new \LogicException(
            'Application number can only be assigned after submission.'
        );
    }

    if ($this->applicationNumber !== '') {
        throw new \LogicException(
            'Application number has already been assigned.'
        );
    }

    $number = trim($number);

    if ($number === '') {
        throw new \InvalidArgumentException(
            'Application number cannot be empty.'
        );
    }

    $this->applicationNumber = $number;

}
   public function getApplicationNumber(): string
{
    return $this->applicationNumber;
}

public function getApplicantRole(): string
{
    return $this->applicantRole;
}

public function getUpdatedAt(): ?\DateTimeImmutable
{
    return $this->updatedAt;
}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getApplicantId(): int
    {
        return $this->applicantId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getSubmittedAt(): ?\DateTimeImmutable
    {
        return $this->submittedAt;
    }
}

