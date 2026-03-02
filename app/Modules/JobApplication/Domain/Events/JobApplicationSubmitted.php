<?php

namespace App\Modules\JobApplication\Domain\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class JobApplicationSubmitted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public string $applicationId
    ) {

    }
}
