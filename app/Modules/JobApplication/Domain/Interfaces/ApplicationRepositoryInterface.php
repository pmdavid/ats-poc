<?php

namespace App\Modules\JobApplication\Domain\Interfaces;

use App\Modules\JobApplication\Domain\Models\Application;

interface ApplicationRepositoryInterface
{
    public function save(Application $applicationDomainModel): void;

    public function findById(string $id): ?Application;

    public function search(?string $term, ?string $status): array;
}
