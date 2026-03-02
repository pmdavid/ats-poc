<?php

namespace App\Modules\JobApplication\Infrastructure\Persistence;

use App\Modules\JobApplication\Domain\Models\Application;
use App\Modules\JobApplication\Domain\Interfaces\ApplicationRepositoryInterface;
use App\Modules\JobApplication\Domain\ValueObjects\AiScore;
use DateTimeImmutable;

class EloquentApplicationRepository implements ApplicationRepositoryInterface
{
    public function save(Application $applicationDomainModel): void
    {
        EloquentApplicationModel::updateOrCreate(['id' => $applicationDomainModel->id],
            [
                'full_name'  => $applicationDomainModel->fullName,
                'email'      => $applicationDomainModel->email,
                'position'   => $applicationDomainModel->position,
                'cv_text'    => $applicationDomainModel->cvText,
                'notes'      => $applicationDomainModel->notes,
                'status'     => $applicationDomainModel->getStatus(),
                'ai_summary' => $applicationDomainModel->getAiSummary(),
                'ai_score'   => $applicationDomainModel->getAiScore(),
                'applied_at' => $applicationDomainModel->appliedAt->format('Y-m-d H:i:s'),
            ]
        );
    }

    public function findById(string $id): ?Application
    {
        $eloquent = EloquentApplicationModel::find($id);
        if (!$eloquent) return null;

        return new Application(
            id: $eloquent->id,
            fullName: $eloquent->full_name,
            email: $eloquent->email,
            position: $eloquent->position,
            cvText: $eloquent->cv_text,
            notes: $eloquent->notes,
            status: $eloquent->status,
            appliedAt: new DateTimeImmutable($eloquent->applied_at),
            aiSummary: $eloquent->ai_summary,
            aiScore: $eloquent->ai_score !== null ? new AiScore($eloquent->ai_score) : null
        );
    }

    public function search(?string $term, ?string $status): array
    {
        return [];
    }
}
