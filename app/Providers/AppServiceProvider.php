<?php

namespace App\Providers;

use App\Models\Peticione;
use App\Policies\PeticionePolicy;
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
        Gate::policy(Peticione::class, PeticionePolicy::class);
    }
}
