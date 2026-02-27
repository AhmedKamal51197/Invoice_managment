<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Contracts
use App\Repositories\Contracts\ContractRepositoryInterface;
use App\Repositories\Contracts\EloquentContractRepository;

// Invoices
use App\Repositories\Invoices\InvoiceRepositoryInterface;
use App\Repositories\Invoices\EloquentInvoiceRepository;

// Payments
use App\Repositories\Payments\PaymentRepositoryInterface;
use App\Repositories\Payments\EloquentPaymentRepository;

// Users
use App\Repositories\Users\UserRepositoryInterface;
use App\Repositories\Users\EloquentUserRepository;

// Tenants
use App\Repositories\Tenants\TenantRepositoryInterface;
use App\Repositories\Tenants\EloquentTenantRepository;
use App\Services\Tax\Calculators\MunicipalFee;
use App\Services\Tax\Calculators\TourismTax;
use App\Services\Tax\Calculators\VatTax;
use App\Services\Tax\Contracts\TaxCalculatorInterface;
use App\Services\Tax\TaxService;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(ContractRepositoryInterface::class, EloquentContractRepository::class);
        $this->app->bind(InvoiceRepositoryInterface::class, EloquentInvoiceRepository::class);
        $this->app->bind(PaymentRepositoryInterface::class, EloquentPaymentRepository::class);
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(TenantRepositoryInterface::class, EloquentTenantRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}