<?php

namespace ZamanSani\Admission\Admission\Infrastructure;

use ZamanSani\Admission\Admission\Domain\Application\Entities\Application;
use ZamanSani\Admission\Admission\Domain\Application\Repositories\ApplicationRepository;

defined('ABSPATH') || exit;

final class WpdbApplicationRepository implements ApplicationRepository
{
    private \wpdb $wpdb;

    private string $table;

    public function __construct(\wpdb $wpdb)
    {
        $this->wpdb = $wpdb;
        $this->table = $wpdb->prefix . 'zs_applications';
    }

    /**
     * Save a new application or update an existing one.
     */
    public function save(Application $application): int
    {
        $data = [
            'application_number' => $application->getApplicationNumber(),
            'applicant_id'       => $application->getApplicantId(),
            'applicant_role'     => $application->getApplicantRole(),
            'status'             => $application->getStatus(),
            'created_at'         => $application->getCreatedAt()->format('Y-m-d H:i:s'),
            'updated_at'         => $application->getUpdatedAt()?->format('Y-m-d H:i:s'),
            'submitted_at'       => $application->getSubmittedAt()?->format('Y-m-d H:i:s'),
        ];

        $id = $application->getId();

        // Insert new application.
        if ($id === null) {

            $data = array_merge($data, [
                'service_sector'        => '',
                'other_sector'          => '',
                'knowledge_status'      => '',
                'science_park_city'     => '',
                'service_lead_time_unit' => '',
                'shipping_lead_time_unit' => '',
                'declaration_name'      => '',
                'form_version'          => '1.0',
            ]);

            $result = $this->wpdb->insert(
                $this->table,
                $data
            );

            if ($result === false) {
                throw new \RuntimeException(
                    'Failed to insert application: ' . $this->wpdb->last_error
                );
            }

            $id = (int) $this->wpdb->insert_id;

            if ($id <= 0) {
                throw new \RuntimeException(
                    'Application was inserted but no valid ID was returned.'
                );
            }

            $application->assignId($id);

            return $id;
        }

        // Verify that the application exists before updating.
        $exists = $this->wpdb->get_var(
            $this->wpdb->prepare(
                "SELECT id FROM {$this->table} WHERE id = %d",
                $id
            )
        );

        if ($exists === null) {
            if ($this->wpdb->last_error !== '') {
                throw new \RuntimeException(
                    'Database error while checking application: ' .
                        $this->wpdb->last_error
                );
            }

            throw new \RuntimeException(
                'Application not found for update. ID: ' . $id
            );
        }

        $result = $this->wpdb->update(
            $this->table,
            $data,
            ['id' => $id]
        );

        if ($result === false) {
            throw new \RuntimeException(
                'Failed to update application: ' . $this->wpdb->last_error
            );
        }

        return $id;
    }

    /**
     * Find an application by its database ID.
     */
    public function findById(int $id): ?Application
    {
        if ($id <= 0) {
            return null;
        }

        $row = $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT
                    id,
                    applicant_id,
                    application_number,
                    applicant_role,
                    status,
                    created_at,
                    updated_at,
                    submitted_at
                FROM {$this->table}
                WHERE id = %d",
                $id
            ),
            ARRAY_A
        );

        if ($row === null) {
            if ($this->wpdb->last_error !== '') {
                throw new \RuntimeException(
                    'Database error while finding application: ' .
                        $this->wpdb->last_error
                );
            }

            return null;
        }

        return Application::reconstitute(
            (int) $row['id'],
            (int) $row['applicant_id'],
            (string) $row['application_number'],
            (string) $row['applicant_role'],
            (string) $row['status'],
            new \DateTimeImmutable($row['created_at']),
            $row['updated_at'] !== null
                ? new \DateTimeImmutable($row['updated_at'])
                : null,
            $row['submitted_at'] !== null
                ? new \DateTimeImmutable($row['submitted_at'])
                : null
        );
    }
}
