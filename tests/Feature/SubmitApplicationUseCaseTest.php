<?php

namespace Tests\Feature;

use App\Modules\JobApplication\Application\SubmitApplicationUseCase;
use App\Modules\JobApplication\Application\Commands\SubmitApplicationCommand;
use App\Modules\JobApplication\Domain\Events\JobApplicationSubmitted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class SubmitApplicationUseCaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_application_and_related_event()
    {
        Event::fake();
        $command = new SubmitApplicationCommand('David Palacios', 'david@test.com', 'Backend Developer', 'Lorem ipsum.......', 'Notes');

        $useCase = app(SubmitApplicationUseCase::class);
        $id      = $useCase->handle($command);

        $this->assertDatabaseHas('applications', [
            'id' => $id,
            'email' => 'david@test.com',
            'full_name' => 'David Palacios'
        ]);

        Event::assertDispatched(JobApplicationSubmitted::class, function ($event) use ($id) {
            return $event->applicationId === $id;
        });
    }
}
