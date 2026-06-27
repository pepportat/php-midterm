<?php

namespace App\Providers;

use App\Models\Task;
use App\Models\Group;
use App\Policies\TaskPolicy;
use App\Policies\GroupPolicy;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    protected $policies =[
        Task::class => TaskPolicy::class,
        Group::class => GroupPolicy::class,
    ];

    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
