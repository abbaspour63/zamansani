<?php
namespace ZamanSani\Admission\Core\Database;
defined('ABSPATH') || exit;

final class DatabaseInstaller
{
    /**
     * Increase this version whenever the database schema changes.
     */
    private const DB_VERSION = '2.3.0';

    private const DB_VERSION_OPTION = 'zs_admission_db_version';

    /**
     * Install or upgrade all plugin tables.
     */
    public static function install(): void
    {
        
        global $wpdb;
        
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $charsetCollate = $wpdb->get_charset_collate();
        $prefix = $wpdb->prefix;
        
        $sqlStatements = [];

        /*
        |--------------------------------------------------------------------------
        | 1. Applicants
        |--------------------------------------------------------------------------
        */

        $sqlStatements[] = "CREATE TABLE {$prefix}zs_applicants (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            applicant_type varchar(20) NOT NULL DEFAULT 'company',
            full_name varchar(190) NOT NULL DEFAULT '',
            national_id varchar(30) NOT NULL DEFAULT '',
            mobile varchar(30) NOT NULL DEFAULT '',
            address text NULL,
            postal_code varchar(20) NOT NULL DEFAULT '',
            position varchar(100) NOT NULL DEFAULT '',
            company_type varchar(100) NOT NULL DEFAULT '',
            company_name varchar(190) NOT NULL DEFAULT '',
            company_national_id varchar(30) NOT NULL DEFAULT '',
            company_registration_number varchar(50) NOT NULL DEFAULT '',
            company_address text NULL,
            company_phone varchar(30) NOT NULL DEFAULT '',
            ceo_name varchar(190) NOT NULL DEFAULT '',
            ceo_national_id varchar(30) NOT NULL DEFAULT '',
            ceo_mobile varchar(30) NOT NULL DEFAULT '',
            ceo_address text NULL,
            ceo_postal_code varchar(20) NOT NULL DEFAULT '',
            legal_representative_name varchar(190) NOT NULL DEFAULT '',
            legal_representative_national_id varchar(30) NOT NULL DEFAULT '',
            legal_representative_mobile varchar(30) NOT NULL DEFAULT '',
            correspondence_email varchar(190) NOT NULL DEFAULT '',
            created_at datetime NOT NULL,
            updated_at datetime DEFAULT NULL,
            PRIMARY KEY  (id),
            KEY national_id (national_id),
            KEY company_national_id (company_national_id),
            KEY company_name (company_name)
        ) ENGINE=InnoDB {$charsetCollate};";

        /*
        |--------------------------------------------------------------------------
        | 2. Applications
        |--------------------------------------------------------------------------
        */

        $sqlStatements[] = "CREATE TABLE {$prefix}zs_applications (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            application_number varchar(50)  DEFAULT NULL ,
            applicant_id bigint(20) unsigned NOT NULL DEFAULT 0,
            applicant_role varchar(30) NOT NULL DEFAULT '',
            status varchar(30) NOT NULL DEFAULT 'draft',
            business_description text NULL,
            service_sector varchar(80) NOT NULL DEFAULT '',
            other_sector varchar(190) NOT NULL DEFAULT '',
            services_description text NULL,
            delivery_other_details text NULL,
            permits_and_standards text NULL,
            knowledge_status varchar(30) NOT NULL DEFAULT '',
            science_park_city varchar(120) NOT NULL DEFAULT '',
            international_experience text NULL,
            service_lead_time_value decimal(8,2) DEFAULT NULL,
            service_lead_time_unit varchar(20) NOT NULL DEFAULT '',
            shipping_lead_time_value decimal(8,2) DEFAULT NULL,
            shipping_lead_time_unit varchar(20) NOT NULL DEFAULT '',
            marketing_methods text NULL,
            declaration_name varchar(190) NOT NULL DEFAULT '',
            declaration_accepted tinyint(1) NOT NULL DEFAULT 0,
            declaration_accepted_at datetime DEFAULT NULL,
            form_version varchar(20) NOT NULL DEFAULT '1.0',
            created_at datetime NOT NULL,
            updated_at datetime DEFAULT NULL,
            submitted_at datetime DEFAULT NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY application_number (application_number),
            KEY applicant_id (applicant_id),
            KEY status (status),
            KEY created_at (created_at)
        ) ENGINE=InnoDB {$charsetCollate};";

        /*
        |--------------------------------------------------------------------------
        | 3. Application Options
        |--------------------------------------------------------------------------
        */

        $sqlStatements[] = "CREATE TABLE {$prefix}zs_application_options (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            application_id bigint(20) unsigned NOT NULL,
            option_group varchar(50) NOT NULL,
            option_value varchar(100) NOT NULL,
            other_text text NULL,
            sort_order smallint(5) unsigned NOT NULL DEFAULT 0,
            PRIMARY KEY  (id),
            KEY application_id (application_id),
            KEY option_group (option_group)
        ) ENGINE=InnoDB {$charsetCollate};";

        /*
        |--------------------------------------------------------------------------
        | 4. Application Services
        |--------------------------------------------------------------------------
        */

        $sqlStatements[] = "CREATE TABLE {$prefix}zs_application_services (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            application_id bigint(20) unsigned NOT NULL,
            service_name varchar(190) NOT NULL DEFAULT '',
            technical_specs text NULL,
            duration_text varchar(150) NOT NULL DEFAULT '',
            description text NULL,
            sort_order smallint(5) unsigned NOT NULL DEFAULT 0,
            PRIMARY KEY  (id),
            KEY application_id (application_id)
        ) ENGINE=InnoDB {$charsetCollate};";

        /*
        |--------------------------------------------------------------------------
        | 5. Application Showroom Spaces
        |--------------------------------------------------------------------------
        */

        $sqlStatements[] = "CREATE TABLE {$prefix}zs_application_spaces (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            application_id bigint(20) unsigned NOT NULL,
            showroom_type varchar(40) NOT NULL DEFAULT '',
            space_type varchar(30) NOT NULL DEFAULT '',
            stand_code varchar(20) NOT NULL DEFAULT '',
            stand_section varchar(5) NOT NULL DEFAULT '',
            floor_number tinyint(3) unsigned DEFAULT NULL,
            box_number smallint(5) unsigned DEFAULT NULL,
            area_sqm decimal(10,2) DEFAULT NULL,
            notes text NULL,
            PRIMARY KEY  (id),
            KEY application_id (application_id),
            KEY showroom_type (showroom_type),
            KEY stand_code (stand_code)
        ) ENGINE=InnoDB {$charsetCollate};";

        /*
        |--------------------------------------------------------------------------
        | 6. Application Documents
        |--------------------------------------------------------------------------
        */

        $sqlStatements[] = "CREATE TABLE {$prefix}zs_application_documents (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            application_id bigint(20) unsigned NOT NULL,
            document_type varchar(80) NOT NULL,
            original_name varchar(255) NOT NULL DEFAULT '',
            stored_name varchar(255) NOT NULL DEFAULT '',
            storage_key varchar(255) NOT NULL DEFAULT '',
            mime_type varchar(100) NOT NULL DEFAULT '',
            file_size bigint(20) unsigned NOT NULL DEFAULT 0,
            review_status varchar(20) NOT NULL DEFAULT 'pending',
            reviewed_by bigint(20) unsigned DEFAULT NULL,
            reviewed_at datetime DEFAULT NULL,
            review_notes text NULL,
            uploaded_at datetime NOT NULL,
            PRIMARY KEY  (id),
            KEY application_id (application_id),
            KEY document_type (document_type),
            KEY review_status (review_status)
        ) ENGINE=InnoDB {$charsetCollate};";

        /*
        |--------------------------------------------------------------------------
        | 7. Application Evaluations
        |--------------------------------------------------------------------------
        */

        $sqlStatements[] = "CREATE TABLE {$prefix}zs_application_evaluations (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            application_id bigint(20) unsigned NOT NULL,
            evaluator_user_id bigint(20) unsigned DEFAULT NULL,
            evaluation_status varchar(20) NOT NULL DEFAULT 'pending',
            decision varchar(20) NOT NULL DEFAULT 'pending',
            criteria_scores longtext NULL,
            overall_comment text NULL,
            evaluated_at datetime DEFAULT NULL,
            created_at datetime NOT NULL,
            updated_at datetime DEFAULT NULL,
            PRIMARY KEY  (id),
            KEY application_id (application_id),
            KEY evaluator_user_id (evaluator_user_id),
            KEY evaluation_status (evaluation_status),
            KEY decision (decision)
        ) ENGINE=InnoDB {$charsetCollate};";



        /*
        |--------------------------------------------------------------------------
        | 8. Contracts
        |--------------------------------------------------------------------------
        */

        $sqlStatements[] = "CREATE TABLE {$prefix}zs_contracts (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            application_id bigint(20) unsigned NOT NULL,
            contract_number varchar(50) DEFAULT NULL,
            status varchar(30) NOT NULL DEFAULT 'draft',
            contract_version varchar(20) NOT NULL DEFAULT '1.0',
            contract_content longtext NULL,
            contract_hash char(64) NOT NULL DEFAULT '',
            created_at datetime NOT NULL,
            sent_at datetime DEFAULT NULL,
            completed_at datetime DEFAULT NULL,
            updated_at datetime DEFAULT NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY contract_number (contract_number),
            KEY application_id (application_id),
            KEY status (status)
        ) ENGINE=InnoDB {$charsetCollate};";

        /*
        |--------------------------------------------------------------------------
        | 9. Contract Signatures
        |--------------------------------------------------------------------------
        */

        $sqlStatements[] = "CREATE TABLE {$prefix}zs_contract_signatures (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            contract_id bigint(20) unsigned NOT NULL,
            party_role varchar(30) NOT NULL,
            signer_name varchar(190) NOT NULL DEFAULT '',
            signer_identity varchar(50) NOT NULL DEFAULT '',
            signature_storage_key varchar(255) NOT NULL DEFAULT '',
            signed_at datetime NOT NULL,
            contract_version varchar(20) NOT NULL DEFAULT '1.0',
            contract_hash char(64) NOT NULL DEFAULT '',
            ip_address varchar(45) NOT NULL DEFAULT '',
            user_agent varchar(255) NOT NULL DEFAULT '',
            PRIMARY KEY  (id),
            KEY contract_id (contract_id),
            KEY party_role (party_role),
            KEY signed_at (signed_at)
        ) ENGINE=InnoDB {$charsetCollate};";

        /*
        |--------------------------------------------------------------------------
        | Execute Database Migrations
        |--------------------------------------------------------------------------
        */

        foreach ($sqlStatements as $sql) {
            dbDelta($sql);
        }
        // Migration 2.3.0: Allow multiple draft contracts without a contract number.
        $contractTable = $prefix . 'zs_contracts';

        $contractNumberColumn = $wpdb->get_row(
            "SHOW COLUMNS FROM `{$contractTable}` LIKE 'contract_number'"
        );

        if (
            $contractNumberColumn &&
            $contractNumberColumn->Null === 'NO'
        ) {
            $alterResult = $wpdb->query(
                "ALTER TABLE `{$contractTable}`
         MODIFY contract_number varchar(50) DEFAULT NULL"
            );

            if ($alterResult === false) {
                error_log(
                    '[ZamanSani Admission] Failed to migrate contract_number: '
                    . $wpdb->last_error
                );

                return;
            }
        }
        /*
|--------------------------------------------------------------------------
| Migrate Application Number
|--------------------------------------------------------------------------
*/

        $applicationsTable = $prefix . 'zs_applications';

        // 1. Make application_number nullable.
        $result = $wpdb->query(
            "ALTER TABLE `{$applicationsTable}`
     MODIFY COLUMN `application_number` varchar(50) NULL DEFAULT NULL"
        );

        if ($result === false) {
            error_log(
                '[ZamanSani Admission] Failed to modify application_number: '
                    . $wpdb->last_error
            );
            return;
        }

        // 2. Inspect current index.
        $indexes = $wpdb->get_results(
            "SHOW INDEX FROM `{$applicationsTable}`
     WHERE Key_name = 'application_number'"
        );

        if (!is_array($indexes)) {
            error_log(
                '[ZamanSani Admission] Failed to inspect application_number index: '
                    . $wpdb->last_error
            );
            return;
        }

        // 3. Check uniqueness.
        $isUnique = (
            !empty($indexes)
            && (int) $indexes[0]->Non_unique === 0
        );

        // 4. Replace normal index with UNIQUE index.
        if (!$isUnique) {

            if (!empty($indexes)) {
                $result = $wpdb->query(
                    "ALTER TABLE `{$applicationsTable}`
             DROP INDEX `application_number`"
                );

                if ($result === false) {
                    error_log(
                        '[ZamanSani Admission] Failed to drop old index: '
                            . $wpdb->last_error
                    );
                    return;
                }
            }

            $result = $wpdb->query(
                "ALTER TABLE `{$applicationsTable}`
         ADD UNIQUE KEY `application_number` (`application_number`)"
            );

            if ($result === false) {
                error_log(
                    '[ZamanSani Admission] Failed to create unique index: '
                        . $wpdb->last_error
                );
                return;
            }
        }

        // 5. Verify actual column definition.
        $column = $wpdb->get_row(
            "SHOW COLUMNS FROM `{$applicationsTable}`
     LIKE 'application_number'"
        );

        $indexes = $wpdb->get_results(
            "SHOW INDEX FROM `{$applicationsTable}`
     WHERE Key_name = 'application_number'"
        );

        if (
            !$column
            || $column->Null !== 'YES'
            || empty($indexes)
            || (int) $indexes[0]->Non_unique !== 0
        ) {
            error_log(
                '[ZamanSani Admission] Application number migration verification failed.'
            );
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Verify Tables and Required Columns
        |--------------------------------------------------------------------------
        */

        $requiredColumns = [
            $prefix . 'zs_applicants' => [
                'id',
                'applicant_type',
                'full_name',
                'national_id',
                'company_name',
                'ceo_name',
                'created_at',
            ],

            $prefix . 'zs_applications' => [
                'id',
                'applicant_id',
                'application_number',
                'status',
                'service_sector',
                'created_at',
            ],

            $prefix . 'zs_application_options' => [
                'id',
                'application_id',
                'option_group',
                'option_value',
            ],

            $prefix . 'zs_application_services' => [
                'id',
                'application_id',
                'service_name',
                'technical_specs',
            ],

            $prefix . 'zs_application_spaces' => [
                'id',
                'application_id',
                'showroom_type',
                'space_type',
            ],

            $prefix . 'zs_application_documents' => [
                'id',
                'application_id',
                'document_type',
                'storage_key',
                'review_status',
            ],

            $prefix . 'zs_application_evaluations' => [
                'id',
                'application_id',
                'evaluation_status',
                'decision',
            ],
                        $prefix . 'zs_contracts' => [
                'id',
                'application_id',
                'contract_number',
                'status',
                'contract_version',
                'contract_content',
                'contract_hash',
                'created_at',
                'sent_at',
                'completed_at',
            ],

            $prefix . 'zs_contract_signatures' => [
                'id',
                'contract_id',
                'party_role',
                'signer_name',
                'signer_identity',
                'signature_storage_key',
                'signed_at',
                'contract_version',
                'contract_hash',
                'ip_address',
                'user_agent',
            ],
        ];

        $migrationErrors = [];

        foreach ($requiredColumns as $tableName => $columns) {

            $existingColumns = $wpdb->get_col(
                "SHOW COLUMNS FROM `{$tableName}`",
                0
            );

            if (!is_array($existingColumns)) {
                $migrationErrors[] = $tableName . ' table verification failed.';
                continue;
            }

            $missingColumns = array_diff(
                $columns,
                $existingColumns
            );

            if (!empty($missingColumns)) {
                $migrationErrors[] = sprintf(
                    '%s missing columns: %s',
                    $tableName,
                    implode(', ', $missingColumns)
                );
            }
        }

        if (!empty($migrationErrors)) {

            error_log(
                '[ZamanSani Admission] Database migration incomplete: '
                    . implode(' | ', $migrationErrors)
            );

            return;
        }

        update_option(
            self::DB_VERSION_OPTION,
            self::DB_VERSION,
            false
        );
    }

    /**
     * Upgrade database when schema version changes.
     */
    public static function maybeUpgrade(): void
    {
        
        $installedVersion = get_option(
            self::DB_VERSION_OPTION
        );

        if ($installedVersion !== self::DB_VERSION) {
            self::install();
        }
    }
}
