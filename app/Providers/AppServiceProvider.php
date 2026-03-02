<?php

namespace App\Providers;

use App\Modules\JobApplication\Domain\Interfaces\ApplicationEnricherInterface;
use App\Modules\JobApplication\Domain\Interfaces\ApplicationRepositoryInterface;
use App\Modules\JobApplication\Infrastructure\Persistence\EloquentApplicationRepository;
use Illuminate\Support\ServiceProvider;
use App\Modules\JobApplication\Infrastructure\ExternalAPIs\LLMApplicationEnricher;
use App\Modules\JobApplication\Domain\Events\JobApplicationSubmitted;
use App\Modules\JobApplication\Infrastructure\Listeners\LaunchApplicationEnrichment;
use Illuminate\Support\Facades\Event;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            ApplicationRepositoryInterface::class,
            EloquentApplicationRepository::class
        );
        $this->app->bind(ApplicationEnricherInterface::class, LLMApplicationEnricher::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(
            JobApplicationSubmitted::class,
            LaunchApplicationEnrichment::class
        );
    }
}
