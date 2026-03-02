<?php

namespace App\Modules\JobApplication\Application\Commands;

class SubmitApplicationCommand
{
    public function __construct(
        public readonly string $fullName,
        public readonly string $email,
        public readonly string $position,
        public readonly string $cvText,
        public readonly ?string $notes = null,
    ) {

    }
}
