<?php

namespace App\Modules\JobApplication\Domain\Enums;

enum ApplicationStatus: string
{
    case PENDING = 'pending';
    case PROCESSED = 'processed';

}
