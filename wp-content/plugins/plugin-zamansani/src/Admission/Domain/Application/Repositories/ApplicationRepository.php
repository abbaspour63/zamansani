<?php


namespace ZamanSani\Admission\Admission\Domain\Application\Repositories;

use ZamanSani\Admission\Admission\Domain\Application\Entities\Application;

defined('ABSPATH') || exit;

interface ApplicationRepository
{
    /**
     * Save an application.
     *
     * @return int The persisted application ID.
     */
    public function save(Application $application): int;

    /**
     * Find an application by its ID.
     */
    public function findById(int $id): ?Application;
}
