<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Data\HelloService;
use App\Data\HelloServiceIndonesia;
use App\Data\Bar;
use App\Data\Foo;
use App\Data\Person;
use Illuminate\Contracts\Support\DeferrableProvider;
use Override;

class CustomServiceProvider extends ServiceProvider implements DeferrableProvider
{

    public array $singletons = [
        HelloService::class => HelloServiceIndonesia::class,
    ];

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        echo "Register CustomServiceProvider \n";

        $this->app->singleton(Foo::class, function ($app) {
            return new Foo();
        });

        $this->app->singleton(Bar::class, function ($app) {
            return new Bar($app->make(Foo::class));
        });

        $this->app->singleton(Person::class, function ($app) {
            return new Person('Default', 'Name');  // ← kasih default value
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    #[Override]
    public function provides(): array
    {
        return [
            Person::class,
            HelloService::class,
            Bar::class,
            Foo::class,
        ];
    }
}
