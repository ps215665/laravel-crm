<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\{
    LeadRepositoryInterface,
    ContactRepositoryInterface,
    CompanyRepositoryInterface,
    DealRepositoryInterface,
    TaskRepositoryInterface,
};
use App\Repositories\Eloquent\{
    LeadRepository,
    ContactRepository,
    CompanyRepository,
    DealRepository,
    TaskRepository,
};

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LeadRepositoryInterface::class, LeadRepository::class);
        $this->app->bind(ContactRepositoryInterface::class, ContactRepository::class);
        $this->app->bind(CompanyRepositoryInterface::class, CompanyRepository::class);
        $this->app->bind(DealRepositoryInterface::class, DealRepository::class);
        $this->app->bind(TaskRepositoryInterface::class, TaskRepository::class);
    }
}
