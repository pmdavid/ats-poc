<?php

namespace App\Modules\JobApplication\Infrastructure\Listeners;

use App\Modules\JobApplication\Domain\Events\JobApplicationSubmitted;
use App\Modules\JobApplication\Infrastructure\Jobs\EnrichApplicationJob;

class LaunchApplicationEnrichment
{
    public function handle(JobApplicationSubmitted $event): void
    {
        EnrichApplicationJob::dispatch($event->applicationId);
    }
}
