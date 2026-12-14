<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('student', fn (User $user) => (bool) $user->is_student && $user->student !== null);
        Gate::define('teacher', fn (User $user) => ! $user->is_student && $user->teacher !== null);
    }
}
