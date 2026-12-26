<?php

namespace ZamanSani\Admission\Admission\Domain\Applicant\Repositories;

use ZamanSani\Admission\Admission\Domain\Applicant\Entities\Applicant;

defined('ABSPATH') || exit;

interface ApplicantRepository
{
    /**
     * Save a new applicant or update an existing one.
     */
    public function save(Applicant $applicant): int;

    /**
     * Find an applicant by its ID.
     */
    public function findById(int $id): ?Applicant;
}
