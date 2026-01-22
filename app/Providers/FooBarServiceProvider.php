<?php

namespace App\Providers;
use App\Data\Bar;
use App\Data\Foo;
use Illuminate\Support\ServiceProvider;
use App\Services\HelloServices;
use App\Services\HelloServicesIndonesia;
use Illuminate\Contracts\Support\DeferrableProvider;

class FooBarServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public array $singletons = [
        HelloServices::class => HelloServicesIndonesia::class
        //jika menggunakan property singletons, maka tidak perlu mendaftarkan di method register
        // Foo::class => Foo::class,
        // Bar::class => Bar::class,
    ];

    public function register()
    {
        // echo "FooBarServiceProvider";
        $this->app->singleton(Foo::class, function($app){
            return new Foo();
        });

        $this->app->singleton(Bar::class, function($app) {
            return new Bar($app->make(Foo::class));
        });
    }

    
    public function boot()
    {
        
    }

    public function provides () {
        return[
            HelloServices::class,Foo::class, Bar::class, HelloServicesIndonesia::class
        ];
    }
}
