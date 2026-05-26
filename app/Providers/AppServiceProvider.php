<?php

namespace App\Providers;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Policies\AssignmentPolicy;
use App\Policies\ClassroomPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(Classroom::class, ClassroomPolicy::class);
        Gate::policy(Assignment::class, AssignmentPolicy::class);
    }
}
