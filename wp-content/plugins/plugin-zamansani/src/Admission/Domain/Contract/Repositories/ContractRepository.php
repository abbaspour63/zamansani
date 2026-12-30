<?php

declare(strict_types=1);

namespace ZamanSani\Admission\Admission\Domain\Contract\Repositories;

use ZamanSani\Admission\Admission\Domain\Contract\Entities\Contract;

defined('ABSPATH') || exit;

interface ContractRepository
{
    /**
     * Save a contract.
     *
     * @return int The persisted contract ID.
     */
    public function save(Contract $contract): int;

    /**
     * Find a contract by its ID.
     */
    public function findById(int $id): ?Contract;

    /**
     * Find a contract by its contract number.
     */
    public function findByContractNumber(string $contractNumber): ?Contract;

    /**
     * Find all contracts belonging to an application.
     *
     * @return Contract[]
     */
    public function findByApplicationId(int $applicationId): array;

    /**
     * Delete a contract by its ID.
     */
    public function delete(int $id): bool;
}
