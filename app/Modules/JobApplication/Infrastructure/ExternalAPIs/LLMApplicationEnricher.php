<?php

namespace App\Modules\JobApplication\Infrastructure\ExternalAPIs;

use App\Modules\JobApplication\Domain\Models\Application;
use App\Modules\JobApplication\Domain\Interfaces\ApplicationEnricherInterface;

class LLMApplicationEnricher implements ApplicationEnricherInterface
{
    public function enrich(Application $application): array
    {
        $scores    = [60, 70, 80, 90];
        $summaries = [
            "Strong candidate with relevant experience as a " . $application->position,
            "Good technical experience, but not much seniority.",
            "Excellent profile with soft skills, high seniority",
            "Standard profile, ideal for a mid position as a " . $application->position
        ];

        $randomSummary = $summaries[array_rand($summaries)];
        $randomScore   = $scores[array_rand($scores)];

        return [
            'summary' => $randomSummary,
            'score' => $randomScore
        ];
    }
}

