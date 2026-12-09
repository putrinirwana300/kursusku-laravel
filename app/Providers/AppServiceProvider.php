<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use App\Observers\CourseObserver;
use App\Observers\ParticipantObserver;
use App\Observers\EnrollmentObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Daftarkan Observer di sini
        Course::observe(CourseObserver::class);
        Participant::observe(ParticipantObserver::class);
        Enrollment::observe(EnrollmentObserver::class);
    }
}