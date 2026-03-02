<?php

namespace Tests\Unit;

use App\Modules\JobApplication\Domain\Models\Application;
use App\Modules\JobApplication\Domain\ValueObjects\AiScore;
use PHPUnit\Framework\TestCase;

class ApplicationTest extends TestCase
{
    public function test_it_can_create_an_application_instance()
    {
        $app = Application::create('John Doe', 'john@example.com', 'Backend', 'My CV content', 'Notes', );

        $this->assertEquals('John Doe', $app->fullName);
        $this->assertNull($app->getAiScore(), 'AI score should be null on creation');
    }

    public function test_it_can_be_enriched_with_ai_results()
    {
        $app = Application::create('John Doe', 'john@example.com', 'Backend', 'CV', 'Notes');

        $score = new AiScore(95);

        $app->updateWithEnrichmentData('Excellent candidate', $score);

        $this->assertEquals(95, $app->getAiScore());
        $this->assertEquals('Excellent candidate', $app->getAiSummary());
    }
}
