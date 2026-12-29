<?php

namespace App\Providers;

use App\Modules\Grading\AiGrader;
use App\Modules\Grading\Grader;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(Grader::class, AiGrader::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
