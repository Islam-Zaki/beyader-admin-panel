<?php

namespace App\Providers;

use App\Models\Academic;
use App\Policies\AcademicPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Auth\Access\Gate; // <-- Import the Gate contract

class AppServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Academic::class => AcademicPolicy::class,
    ];

    /**
     * Bootstrap any application services.
     */
    public function boot(Gate $gate): void // <-- Inject the Gate here
    {
        // Call the method to load policies
        $this->registerPolicies($gate);
        
        // ... any other boot logic
    }

    /**
     * Register the application's policies.
     *
     * This is the method we must manually define since AppServiceProvider doesn't inherit it.
     */
    public function registerPolicies(Gate $gate)
    {
        foreach ($this->policies as $model => $policy) {
            $gate->policy($model, $policy);
        }
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
}