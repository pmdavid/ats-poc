<?php

namespace App\Modules\JobApplication\Application;

use App\Modules\JobApplication\Application\Commands\SubmitApplicationCommand;
use App\Modules\JobApplication\Domain\Events\JobApplicationSubmitted;
use App\Modules\JobApplication\Domain\Interfaces\ApplicationRepositoryInterface;
use App\Modules\JobApplication\Domain\Models\Application;

class SubmitApplicationUseCase
{
    public function __construct(private readonly ApplicationRepositoryInterface $repository) {

    }

    public function handle(SubmitApplicationCommand $command): string
    {
        $application = Application::create(
            $command->fullName,
            $command->email,
            $command->position,
            $command->cvText,
            $command->notes
        );

        $this->repository->save($application);

        event(new JobApplicationSubmitted($application->id));

        return $application->id;
    }
}
