<?php

declare(strict_types=1);
namespace ZamanSani\Admission\Admission\Domain\Contract\Entities;

defined('ABSPATH') || exit;

final class Contract
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SENT = 'sent';
    public const STATUS_SIGNED = 'signed';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    private ?int $id;
    private int $applicationId;
    private string $contractNumber;
    private string $status;
    private string $contractVersion;
    private string $contractContent;
    private string $contractHash;
    private string $createdAt;
    private ?string $sentAt;
    private ?string $completedAt;
    private ?string $updatedAt;

    private function __construct(
        ?int $id,
        int $applicationId,
        string $contractNumber,
        string $status,
        string $contractVersion,
        string $contractContent,
        string $contractHash,
        string $createdAt,
        ?string $sentAt,
        ?string $completedAt,
        ?string $updatedAt
    ) {
        if ($id !== null && $id <= 0) {
            throw new \InvalidArgumentException('Invalid contract ID.');
        }

        if ($applicationId <= 0) {
            throw new \InvalidArgumentException('Invalid application ID.');
        }

        if ($contractVersion === '') {
            throw new \InvalidArgumentException('Contract version is required.');
        }

        if ($createdAt === '') {
            throw new \InvalidArgumentException('Creation date is required.');
        }

        $allowedStatuses = [
            self::STATUS_DRAFT,
            self::STATUS_SENT,
            self::STATUS_SIGNED,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLED,
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new \InvalidArgumentException('Invalid contract status.');
        }

        if ($contractHash !== '' && !preg_match('/^[a-f0-9]{64}$/i', $contractHash)) {
            throw new \InvalidArgumentException('Invalid contract hash.');
        }

        $this->id = $id;
        $this->applicationId = $applicationId;
        $this->contractNumber = $contractNumber;
        $this->status = $status;
        $this->contractVersion = $contractVersion;
        $this->contractContent = $contractContent;
        $this->contractHash = $contractHash;
        $this->createdAt = $createdAt;
        $this->sentAt = $sentAt;
        $this->completedAt = $completedAt;
        $this->updatedAt = $updatedAt;
    }

    public static function createDraft(
        int $applicationId,
        string $contractContent,
        string $contractVersion = '1.0'
    ): self {
        return new self(
            null,
            $applicationId,
            '',
            self::STATUS_DRAFT,
            $contractVersion,
            $contractContent,
            '',
            gmdate('Y-m-d H:i:s'),
            null,
            null,
            null
        );
    }

    public static function reconstitute(
        int $id,
        int $applicationId,
        string $contractNumber,
        string $status,
        string $contractVersion,
        string $contractContent,
        string $contractHash,
        string $createdAt,
        ?string $sentAt,
        ?string $completedAt,
        ?string $updatedAt
    ): self {
        return new self(
            $id,
            $applicationId,
            $contractNumber,
            $status,
            $contractVersion,
            $contractContent,
            $contractHash,
            $createdAt,
            $sentAt,
            $completedAt,
            $updatedAt
        );
    }

    public function assignId(int $id): void
    {
        if ($id <= 0 || $this->id !== null) {
            throw new \LogicException('Contract ID cannot be assigned.');
        }

        $this->id = $id;
    }

    public function assignContractNumber(string $contractNumber): void
    {
        if ($this->status !== self::STATUS_DRAFT || trim($contractNumber) === '') {
            throw new \LogicException('Contract number cannot be assigned.');
        }

        $this->contractNumber = trim($contractNumber);
    }

    public function send(string $sentAt): void
    {
        if ($this->status !== self::STATUS_DRAFT || $this->contractNumber === '') {
            throw new \LogicException('Only a numbered draft contract can be sent.');
        }

        if ($sentAt === '') {
            throw new \InvalidArgumentException('Sent date is required.');
        }

        $this->contractHash = hash('sha256', $this->contractContent);
        $this->sentAt = $sentAt;
        $this->status = self::STATUS_SENT;
        $this->updatedAt = $sentAt;
    }

    public function markSigned(): void
    {
        if ($this->status !== self::STATUS_SENT) {
            throw new \LogicException('Only a sent contract can be signed.');
        }

        $this->status = self::STATUS_SIGNED;
    }

    public function complete(string $completedAt): void
    {
        if ($this->status !== self::STATUS_SIGNED) {
            throw new \LogicException('Both parties must sign before completion.');
        }

        if ($completedAt === '') {
            throw new \InvalidArgumentException('Completion date is required.');
        }

        $this->completedAt = $completedAt;
        $this->status = self::STATUS_COMPLETED;
        $this->updatedAt = $completedAt;
    }

    public function cancel(): void
    {
        if (in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_CANCELLED], true)) {
            throw new \LogicException('This contract cannot be cancelled.');
        }

        $this->status = self::STATUS_CANCELLED;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getApplicationId(): int
    {
        return $this->applicationId;
    }

    public function getContractNumber(): string
    {
        return $this->contractNumber;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getContractVersion(): string
    {
        return $this->contractVersion;
    }

    public function getContractContent(): string
    {
        return $this->contractContent;
    }

    public function getContractHash(): string
    {
        return $this->contractHash;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    public function getSentAt(): ?string
    {
        return $this->sentAt;
    }

    public function getCompletedAt(): ?string
    {
        return $this->completedAt;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }
    // public function getup():?string
    // {
    //     return $this->$_COOKIE;
    // }
}
