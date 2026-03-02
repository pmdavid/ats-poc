<?php


namespace App\Modules\JobApplication\Domain\Models;

use App\Modules\JobApplication\Domain\Enums\ApplicationStatus;
use App\Modules\JobApplication\Domain\ValueObjects\AiScore;
use DateTimeImmutable;
use Illuminate\Support\Str;
use InvalidArgumentException;

class Application
{
    public function __construct(
        public readonly string $id,
        public readonly string $fullName,
        public readonly string $email,
        public readonly string $position,
        public readonly string $cvText,
        public readonly ?string $notes,
        private ApplicationStatus $status,
        public readonly DateTimeImmutable $appliedAt,
        private ?string $aiSummary = null,
        private ?AiScore $aiScore = null
    ) {}

    public static function create(
        string $fullName,
        string $email,
        string $position,
        string $cvText,
        ?string $notes
    ): self {
        return new self(
            id: (string) Str::uuid(),
            fullName: $fullName,
            email: $email,
            position: $position,
            cvText: $cvText,
            notes: $notes,
            status: ApplicationStatus::PENDING,
            appliedAt: new DateTimeImmutable()
        );
    }

    public function updateWithEnrichmentData(string $summary, AiScore $aiScore): void
    {
        $this->aiSummary = $summary;
        $this->aiScore   = $aiScore;
        $this->status    = ApplicationStatus::PROCESSED;
    }

    public function getStatus(): ApplicationStatus
    {
        return $this->status;
    }
    public function getAiSummary(): ?string
    {
        return $this->aiSummary;
    }
    public function getAiScore(): ?int
    {
        return $this->aiScore?->getValue();
    }

    public function hasStatusProcessed(): bool
    {
        return $this->status === ApplicationStatus::PROCESSED;
    }

    public function hasStatusPending(): bool
    {
        return $this->status === ApplicationStatus::PENDING;
    }
}
