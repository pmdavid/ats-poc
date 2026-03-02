<?php

namespace Tests\Feature;

use App\Modules\JobApplication\Infrastructure\Jobs\EnrichApplicationJob;
use App\Modules\JobApplication\Domain\Interfaces\ApplicationEnricherInterface;
use App\Modules\JobApplication\Infrastructure\Persistence\EloquentApplicationModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrichApplicationJobTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_it_updates_application_with_enrichment_results_successfully()
    {
        $application = EloquentApplicationModel::factory()->create(['ai_score' => null, 'ai_summary' => null]);

        $this->mock(ApplicationEnricherInterface::class, function ($mock) {
            $mock->shouldReceive('enrich')->once()->andReturn(['score' => 60, 'summary' => 'Good technical background, but not much seniority.']);
        });

        $job = new EnrichApplicationJob($application->id);
        app()->call([$job, 'handle']);

        $application->refresh();

        $this->assertEquals(60, $application->ai_score);
        $this->assertEquals('Good technical background, but not much seniority.', $application->ai_summary);
    }
}
