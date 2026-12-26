<?php
namespace ZamanSani\Admission\Admission\Infrastructure\Persistence;
use ZamanSani\Admission\Admission\Domain\Applicant\Entities\Applicant;
use ZamanSani\Admission\Admission\Domain\Applicant\Repositories\ApplicantRepository;

defined('ABSPATH') || exit;

final class WpdbApplicantRepository implements ApplicantRepository
{
    private \wpdb $wpdb;

    private string $table;
    
    public function __construct(\wpdb $wpdb)
{
    $this->wpdb = $wpdb;
    $this->table = $wpdb->prefix . 'zs_applicants';
}


    public function save(Applicant $applicant): int
    {
        $data = [
            'applicant_type' => $applicant->getApplicantType(),
            'full_name' => $applicant->getFullName(),
            'national_id' => $applicant->getNationalId(),
            'mobile' => $applicant->getMobile(),
            'address' => $applicant->getAddress(),
            'postal_code' => $applicant->getPostalCode() ?? '',
            'position' => $applicant->getPosition(),

            'company_type' => $applicant->getCompanyType() ?? '',
            'company_name' => $applicant->getCompanyName() ?? '',
            'company_national_id' => $applicant->getCompanyNationalId() ?? '',
            'company_registration_number' => $applicant->getCompanyRegistrationNumber() ?? '',
            'company_address' => $applicant->getCompanyAddress(),
            'company_phone' => $applicant->getCompanyPhone() ?? '',

            'ceo_name' => $applicant->getCeoName() ?? '',
            'ceo_national_id' => $applicant->getCeoNationalId() ?? '',
            'ceo_mobile' => $applicant->getCeoMobile() ?? '',
            'ceo_address' => $applicant->getCeoAddress(),
            'ceo_postal_code' => $applicant->getCeoPostalCode() ?? '',

            'legal_representative_name' => $applicant->getLegalRepresentativeName() ?? '',
            'legal_representative_national_id' => $applicant->getLegalRepresentativeNationalId() ?? '',
            'legal_representative_mobile' => $applicant->getLegalRepresentativeMobile() ?? '',

            'correspondence_email' => $applicant->getCorrespondenceEmail() ?? '',
            'updated_at' => current_time('mysql'),
        ];

        if ($applicant->getId() === null) {
            $data['created_at'] = current_time('mysql');

            $result = $this->wpdb->insert(
                $this->table,
                $data
            );

            if ($result === false) {
                throw new \RuntimeException(
                    'Failed to save applicant: ' . $this->wpdb->last_error
                );
            }

            $id = (int) $this->wpdb->insert_id;

            $applicant->assignId($id);

            return $id;
        }

        $result = $this->wpdb->update(
            $this->table,
            $data,
            ['id' => $applicant->getId()]
        );

        if ($result === false) {
            throw new \RuntimeException(
                'Failed to update applicant: ' . $this->wpdb->last_error
            );
        }

        return $applicant->getId();
    }

    public function findById(int $id): ?Applicant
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
                'Failed to find applicant: ' . $this->wpdb->last_error
            );
        }

        if ($row === null) {
            return null;
        }

        $applicant = Applicant::create(
            (string) $row['applicant_type'],
            (string) $row['full_name'],
            (string) $row['national_id'],
            (string) $row['mobile'],
            $row['address'] !== '' ? $row['address'] : null,
            $row['postal_code'] !== '' ? $row['postal_code'] : null,
           [
    'position' => $row['position'],

    'company_type' => $row['company_type'],
    'company_name' => $row['company_name'],
    'company_national_id' => $row['company_national_id'],
    'company_registration_number' => $row['company_registration_number'],
    'company_address' => $row['company_address'],
    'company_phone' => $row['company_phone'],

    'ceo_name' => $row['ceo_name'],
    'ceo_national_id' => $row['ceo_national_id'],
    'ceo_mobile' => $row['ceo_mobile'],
    'ceo_address' => $row['ceo_address'],
    'ceo_postal_code' => $row['ceo_postal_code'],

    'legal_representative_name' => $row['legal_representative_name'],
    'legal_representative_national_id' => $row['legal_representative_national_id'],
    'legal_representative_mobile' => $row['legal_representative_mobile'],

    'correspondence_email' => $row['correspondence_email'],
]
        );

        $applicant->assignId((int) $row['id']);

        return $applicant;
    }
}
