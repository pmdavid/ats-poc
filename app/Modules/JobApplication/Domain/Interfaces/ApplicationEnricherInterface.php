<?php

namespace App\Modules\JobApplication\Domain\Interfaces;

use App\Modules\JobApplication\Domain\Models\Application;

interface ApplicationEnricherInterface
{
    public function enrich(Application $application): array;
}
