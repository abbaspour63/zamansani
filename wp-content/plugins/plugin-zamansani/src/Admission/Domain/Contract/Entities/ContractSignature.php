<?php

declare(strict_types=1);

namespace ZamanSani\Admission\Admission\Domain\Contract\Entities;

defined('ABSPATH') || exit;

final class ContractSignature
{
    public const PARTY_APPLICANT = 'applicant';
    public const PARTY_ZAMANSANI = 'zamansani';

    private ?int $id;
    private int $contractId;
    private string $partyRole;
    private string $signerName;
    private string $signerIdentity;
    private string $signatureStorageKey;
    private string $signedAt;
    private string $contractVersion;
    private string $contractHash;
    private string $ipAddress;
    private string $userAgent;

    private function __construct(
        ?int $id,
        int $contractId,
        string $partyRole,
        string $signerName,
        string $signerIdentity,
        string $signatureStorageKey,
        string $signedAt,
        string $contractVersion,
        string $contractHash,
        string $ipAddress,
        string $userAgent
    ) {
        if ($id !== null && $id <= 0) {
            throw new \InvalidArgumentException('Invalid signature ID.');
        }

        if ($contractId <= 0) {
            throw new \InvalidArgumentException('Invalid contract ID.');
        }

        $allowedRoles = [
            self::PARTY_APPLICANT,
            self::PARTY_ZAMANSANI,
        ];

        if (!in_array($partyRole, $allowedRoles, true)) {
            throw new \InvalidArgumentException('Invalid signer role.');
        }

        if (trim($signerName) === '') {
            throw new \InvalidArgumentException('Signer name is required.');
        }

        if (trim($signerIdentity) === '') {
            throw new \InvalidArgumentException('Signer identity is required.');
        }

        if (trim($signatureStorageKey) === '') {
            throw new \InvalidArgumentException('Signature storage key is required.');
        }

        if ($signedAt === '') {
            throw new \InvalidArgumentException('Signature date is required.');
        }

        if ($contractVersion === '') {
            throw new \InvalidArgumentException('Contract version is required.');
        }

        if (!preg_match('/^[a-f0-9]{64}$/i', $contractHash)) {
            throw new \InvalidArgumentException('Invalid contract hash.');
        }

        if (strlen($ipAddress) > 45) {
            throw new \InvalidArgumentException('Invalid IP address length.');
        }

        if (strlen($userAgent) > 255) {
            throw new \InvalidArgumentException('Invalid user agent length.');
        }

        $this->id = $id;
        $this->contractId = $contractId;
        $this->partyRole = $partyRole;
        $this->signerName = trim($signerName);
        $this->signerIdentity = trim($signerIdentity);
        $this->signatureStorageKey = trim($signatureStorageKey);
        $this->signedAt = $signedAt;
        $this->contractVersion = $contractVersion;
        $this->contractHash = strtolower($contractHash);
        $this->ipAddress = $ipAddress;
        $this->userAgent = $userAgent;
    }

    public static function create(
        int $contractId,
        string $partyRole,
        string $signerName,
        string $signerIdentity,
        string $signatureStorageKey,
        string $signedAt,
        string $contractVersion,
        string $contractHash,
        string $ipAddress = '',
        string $userAgent = ''
    ): self {
        return new self(
            null,
            $contractId,
            $partyRole,
            $signerName,
            $signerIdentity,
            $signatureStorageKey,
            $signedAt,
            $contractVersion,
            $contractHash,
            $ipAddress,
            $userAgent
        );
    }

    public static function reconstitute(
        int $id,
        int $contractId,
        string $partyRole,
        string $signerName,
        string $signerIdentity,
        string $signatureStorageKey,
        string $signedAt,
        string $contractVersion,
        string $contractHash,
        string $ipAddress,
        string $userAgent
    ): self {
        return new self(
            $id,
            $contractId,
            $partyRole,
            $signerName,
            $signerIdentity,
            $signatureStorageKey,
            $signedAt,
            $contractVersion,
            $contractHash,
            $ipAddress,
            $userAgent
        );
    }

    public function assignId(int $id): void
    {
        if ($id <= 0 || $this->id !== null) {
            throw new \LogicException('Signature ID cannot be assigned.');
        }

        $this->id = $id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContractId(): int
    {
        return $this->contractId;
    }

    public function getPartyRole(): string
    {
        return $this->partyRole;
    }

    public function getSignerName(): string
    {
        return $this->signerName;
    }

    public function getSignerIdentity(): string
    {
        return $this->signerIdentity;
    }

    public function getSignatureStorageKey(): string
    {
        return $this->signatureStorageKey;
    }

    public function getSignedAt(): string
    {
        return $this->signedAt;
    }

    public function getContractVersion(): string
    {
        return $this->contractVersion;
    }

    public function getContractHash(): string
    {
        return $this->contractHash;
    }

    public function getIpAddress(): string
    {
        return $this->ipAddress;
    }

    public function getUserAgent(): string
    {
        return $this->userAgent;
    }
}
