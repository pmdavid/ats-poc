<?php

namespace App\Modules\JobApplication\Infrastructure\Jobs;

use App\Modules\JobApplication\Domain\Interfaces\ApplicationRepositoryInterface;
use App\Modules\JobApplication\Domain\Interfaces\ApplicationEnricherInterface;
use App\Modules\JobApplication\Domain\ValueObjects\AiScore;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class EnrichApplicationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private readonly string $applicationId
    ) {}

    public function handle(ApplicationRepositoryInterface $repository, ApplicationEnricherInterface $aiService): void
    {
        $application = $repository->findById($this->applicationId);

        if (!$application) return;

        sleep(5);
        $result           = $aiService->enrich($application);
        $scoreValueObject = new AiScore($result['score']);
        $application->updateWithEnrichmentData($result['summary'], $scoreValueObject);

        $repository->save($application);
    }
}
