<?php
declare(strict_types=1);
namespace ZamanSani\Admission\Admission\Domain\Contract\Repositories;
use ZamanSani\Admission\Admission\Domain\Contract\Entities\ContractSignature;
defined('ABSPATH') || exit;

interface ContractSignatureRepository
{
    /**
     * Save a contract signature.
     *
     * @return int The persisted signature ID.
     */
    public function save(ContractSignature $signature): int;

    /**
     * Find a signature by its ID.
     */
    public function findById(int $id): ?ContractSignature;

    /**
     * Find a signature by contract ID and party role.
     */
    public function findByContractAndRole(
        int $contractId,
        string $partyRole
    ): ?ContractSignature;

    /**
     * Find all signatures belonging to a contract.
     *
     * @return ContractSignature[]
     */
    public function findByContractId(int $contractId): array;

    /**
     * Delete a signature by its ID.
     */
    public function delete(int $id): bool;
}
