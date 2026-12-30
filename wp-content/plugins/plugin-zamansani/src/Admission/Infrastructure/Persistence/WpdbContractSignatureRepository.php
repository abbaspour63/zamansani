<?php

declare(strict_types=1);

namespace ZamanSani\Admission\Admission\Infrastructure\Persistence;

use ZamanSani\Admission\Admission\Domain\Contract\Entities\ContractSignature;
use ZamanSani\Admission\Admission\Domain\Contract\Repositories\ContractSignatureRepository;

defined('ABSPATH') || exit;

final class WpdbContractSignatureRepository implements ContractSignatureRepository
{
    private \wpdb $wpdb;

    private string $table;

    public function __construct(\wpdb $wpdb)
    {
        $this->wpdb = $wpdb;
        $this->table = $wpdb->prefix . 'zs_contract_signatures';
    }

    public function save(ContractSignature $signature): int
    {
        $existing = $this->findByContractAndRole(
            $signature->getContractId(),
            $signature->getPartyRole()
        );

        if (
            $existing !== null
            && $existing->getId() !== $signature->getId()
        ) {
            throw new \LogicException(
                'A signature already exists for this contract and party role.'
            );
        }

        $data = [
            'contract_id' => $signature->getContractId(),
            'party_role' => $signature->getPartyRole(),
            'signer_name' => $signature->getSignerName(),
            'signer_identity' => $signature->getSignerIdentity(),
            'signature_storage_key' => $signature->getSignatureStorageKey(),
            'signed_at' => $signature->getSignedAt(),
            'contract_version' => $signature->getContractVersion(),
            'contract_hash' => $signature->getContractHash(),
            'ip_address' => $signature->getIpAddress(),
            'user_agent' => $signature->getUserAgent(),
        ];

        if ($signature->getId() === null) {
            $result = $this->wpdb->insert($this->table, $data);

            if ($result === false) {
                throw new \RuntimeException(
                    'Failed to save contract signature: ' . $this->wpdb->last_error
                );
            }

            $id = (int) $this->wpdb->insert_id;

            if ($id <= 0) {
                throw new \RuntimeException(
                    'Contract signature was saved but no valid ID was returned.'
                );
            }

            $signature->assignId($id);

            return $id;
        }

        $result = $this->wpdb->update(
            $this->table,
            $data,
            ['id' => $signature->getId()]
        );

        if ($result === false) {
            throw new \RuntimeException(
                'Failed to update contract signature: ' . $this->wpdb->last_error
            );
        }

        return $signature->getId();
    }

    public function findById(int $id): ?ContractSignature
    {
        if ($id <= 0) {
            return null;
        }

        $query = $this->wpdb->prepare(
            "SELECT * FROM {$this->table} WHERE id = %d LIMIT 1",
            $id
        );

        $row = $this->wpdb->get_row($query, ARRAY_A);

        if ($this->wpdb->last_error !== '') {
            throw new \RuntimeException(
                'Failed to find contract signature: ' . $this->wpdb->last_error
            );
        }

        return $row === null ? null : $this->hydrate($row);
    }

    public function findByContractAndRole(
        int $contractId,
        string $partyRole
    ): ?ContractSignature {
        if ($contractId <= 0) {
            return null;
        }

        if (!in_array($partyRole, [
            ContractSignature::PARTY_APPLICANT,
            ContractSignature::PARTY_ZAMANSANI,
        ], true)) {
            throw new \InvalidArgumentException('Invalid signer role.');
        }

        $query = $this->wpdb->prepare(
            "SELECT * FROM {$this->table}
             WHERE contract_id = %d AND party_role = %s
             LIMIT 1",
            $contractId,
            $partyRole
        );

        $row = $this->wpdb->get_row($query, ARRAY_A);

        if ($this->wpdb->last_error !== '') {
            throw new \RuntimeException(
                'Failed to find contract signature by role: ' . $this->wpdb->last_error
            );
        }

        return $row === null ? null : $this->hydrate($row);
    }

    public function findByContractId(int $contractId): array
    {
        if ($contractId <= 0) {
            return [];
        }

        $query = $this->wpdb->prepare(
            "SELECT * FROM {$this->table}
             WHERE contract_id = %d
             ORDER BY signed_at ASC, id ASC",
            $contractId
        );

        $rows = $this->wpdb->get_results($query, ARRAY_A);

        if ($this->wpdb->last_error !== '') {
            throw new \RuntimeException(
                'Failed to find contract signatures: ' . $this->wpdb->last_error
            );
        }

        return array_map(
            fn(array $row): ContractSignature => $this->hydrate($row),
            $rows ?? []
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

        if ($result === false) {
            throw new \RuntimeException(
                'Failed to delete contract signature: ' . $this->wpdb->last_error
            );
        }

        return $result > 0;
    }

    private function hydrate(array $row): ContractSignature
    {
        return ContractSignature::reconstitute(
            (int) $row['id'],
            (int) $row['contract_id'],
            (string) $row['party_role'],
            (string) $row['signer_name'],
            (string) $row['signer_identity'],
            (string) $row['signature_storage_key'],
            (string) $row['signed_at'],
            (string) $row['contract_version'],
            (string) $row['contract_hash'],
            (string) $row['ip_address'],
            (string) $row['user_agent']
        );
    }
}
