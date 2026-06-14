<?php

namespace App\Providers;

use App\Repositories\Interfaces\InvoiceRepositoryInterface;
use App\Repositories\Interfaces\ProductInterFace;
use App\Repositories\Interfaces\ProductRepositoryInterfaceInterFace;
use App\Repositories\Interfaces\SectionsRepositoryInterfaceInterFace;
use App\Repositories\InvoiceRepository;
use App\Repositories\productRepository;
use App\Repositories\sectionsRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
         $this->app->bind(
        ProductRepositoryInterfaceInterFace::class,
        ProductRepository::class,
    );

    $this->app->bind(
        InvoiceRepositoryInterface::class,
        InvoiceRepository::class,
    );
    $this->app->bind(
        SectionsRepositoryInterfaceInterFace::class,
        sectionsRepository::class,
    );
    
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
