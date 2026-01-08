<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Department\{
    CreateDepartmentService,
    CreateDepartmentServiceInterface,
    DepartmentService,
    DepartmentServiceInterface
};


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
   public function register(): void
    {
        $this->app->bind(
            CreateDepartmentServiceInterface::class,
            CreateDepartmentService::class
        );

        $this->app->bind(
            DepartmentServiceInterface::class,
            DepartmentService::class
        );
    }


    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}