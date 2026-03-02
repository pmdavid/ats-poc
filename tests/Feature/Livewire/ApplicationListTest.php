<?php

namespace Tests\Feature\Livewire;

use App\Livewire\ApplicationList;
use App\Modules\JobApplication\Infrastructure\Persistence\EloquentApplicationModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ApplicationListTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_filters_applications_by_search_text()
    {
        EloquentApplicationModel::factory()->create(['full_name' => 'Test Prueba', 'email' => 'test@prueba.com']);
        EloquentApplicationModel::factory()->create(['full_name' => 'David Palacios', 'email' => 'david@palacios.com']);

        Livewire::test(ApplicationList::class)
            ->set('search', 'Test')
            ->assertSee('Test Prueba')
            ->assertDontSee('David Palacios');
    }

    /** @test */
    public function it_filters_applications_by_position_and_status()
    {
        EloquentApplicationModel::factory()->processed()->create([
            'full_name' => 'David Palacios',
            'position' => 'Backend Developer'
        ]);

        Livewire::test(ApplicationList::class)
            ->set('position', 'Backend Developer')
            ->assertSee('David Palacios')
            ->assertDontSee('Daniel Garcia');

        EloquentApplicationModel::factory()->create([
            'full_name' => 'Daniel Garcia',
            'position' => 'Frontend Developer',
            'ai_score' => null
        ]);

        Livewire::test(ApplicationList::class)
            ->set('status', 'pending')
            ->assertSee('Daniel Garcia')
            ->assertDontSee('David Palacios');
    }
}
