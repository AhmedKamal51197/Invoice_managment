<?php

namespace App\Providers;

use App\Repositories\Contracts\ContractRepositoryInterface;
use App\Repositories\Contracts\EloquentContractRepository;
use App\Repositories\Invoices\EloquentInvoiceRepository;
use App\Repositories\Invoices\InvoiceRepositoryInterface;
use App\Repositories\Users\EloquentUserRepository;
use App\Repositories\Users\UserRepositoryInterface;
use Illuminate\Support\ServiceProvider;

use App\Services\Tax\Calculators\MunicipalFee;
use App\Services\Tax\Calculators\TourismTax;
use App\Services\Tax\Calculators\VatTax;
use App\Services\Tax\TaxService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(TaxService::class, function ($app) {
            return new TaxService([
                $app->make(VatTax::class),
                $app->make(MunicipalFee::class),
                $app->make(TourismTax::class),
            ]);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
