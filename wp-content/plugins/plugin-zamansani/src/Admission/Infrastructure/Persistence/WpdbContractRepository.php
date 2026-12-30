<?php

declare(strict_types=1);

namespace ZamanSani\Admission\Admission\Infrastructure\Persistence;

defined('ABSPATH') || exit;

use ZamanSani\Admission\Admission\Domain\Contract\Entities\Contract;
use ZamanSani\Admission\Admission\Domain\Contract\Repositories\ContractRepository;

final class WpdbContractRepository implements ContractRepository
{
    private \wpdb $wpdb;
    private string $table;

    public function __construct(\wpdb $wpdb)
    {
        $this->wpdb = $wpdb;
        $this->table = $wpdb->prefix . 'zs_contracts';
    }

    public function save(Contract $contract): int
    {
        $data = [
            'application_id'   => $contract->getApplicationId(),
            'contract_number'  => $contract->getContractNumber(),
            'status'           => $contract->getStatus(),
            'contract_version' => $contract->getContractVersion(),
            'contract_content' => $contract->getContractContent(),
            'contract_hash'    => $contract->getContractHash(),
            'created_at'       => $contract->getCreatedAt(),
            'sent_at'          => $contract->getSentAt(),
            'completed_at'     => $contract->getCompletedAt(),
            'updated_at'       => $contract->getUpdatedAt(),
        ];
        $formats = [
            '%d',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
        ];

        if ($contract->getId() === null) {
            $result = $this->wpdb->insert($this->table, $data, $formats);

            if ($result === false) {
                throw new \RuntimeException(
                    'Failed to save contract: ' . $this->wpdb->last_error
                );
            }

            $id = (int) $this->wpdb->insert_id;

            if ($id <= 0) {
                throw new \RuntimeException('Contract ID was not generated.');
            }

            $contract->assignId($id);

            return $id;
        }

        $result = $this->wpdb->update(
            $this->table,
            $data,
            ['id' => $contract->getId()],
            $formats,
            ['%d']
        );

        if ($result === false) {
            throw new \RuntimeException(
                'Failed to update contract: ' . $this->wpdb->last_error
            );
        }

        return $contract->getId();
    }

    public function findById(int $id): ?Contract
    {
        if ($id <= 0) {
            return null;
        }

        $row = $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE id = %d LIMIT 1",
                $id
            )
        );

        return $row ? $this->hydrate($row) : null;
    }

    public function findByContractNumber(string $contractNumber): ?Contract
    {
        $contractNumber = trim($contractNumber);

        if ($contractNumber === '') {
            return null;
        }

        $row = $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE contract_number = %s LIMIT 1",
                $contractNumber
            )
        );

        return $row ? $this->hydrate($row) : null;
    }

    public function findByApplicationId(int $applicationId): array
    {
        if ($applicationId <= 0) {
            return [];
        }

        $rows = $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->table}
                 WHERE application_id = %d
                 ORDER BY created_at DESC, id DESC",
                $applicationId
            )
        );

        if (!is_array($rows)) {
            return [];
        }

        return array_map(
            fn(object $row): Contract => $this->hydrate($row),
            $rows
        );
    }

    public function delete(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $result = $this->wpdb->delete(
            $this->table,
            ['id' => $id],
            ['%d']
        );

        return $result === 1;
    }

    private function hydrate(object $row): Contract
    {
        return Contract::reconstitute(
            (int) $row->id,
            (int) $row->application_id,
            (string) $row->contract_number,
            (string) $row->status,
            (string) $row->contract_version,
            (string) ($row->contract_content ?? ''),
            (string) $row->contract_hash,
            (string) $row->created_at,
            $row->sent_at !== null ? (string) $row->sent_at : null,
            $row->completed_at !== null ? (string) $row->completed_at : null,
            $row->updated_at !== null ? (string) $row->updated_at : null
        );
    }
}
