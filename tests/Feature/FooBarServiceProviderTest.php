<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Data\Foo;
use App\Data\Bar;
use App\Services\HelloServices;
use App\Services\HelloServicesIndonesia;

class FooBarServiceProviderTest extends TestCase
{
    //    protected function setUp(): void
    // {
    //     parent::setUp();
        
    //     // Force register service provider
    //     $this->app->register(\App\Providers\FooBarServiceProvider::class);
    // }
    
    public function testServiceProvider() {
        $foo1 = $this->app->make(Foo::class);
        $foo2 = $this->app->make(Foo::class);

        self::assertSame($foo1, $foo2);

        $bar1 = $this->app->make(Bar::class);
        $bar2 = $this->app->make(Bar::class);

        self::assertSame($bar1, $bar2);
        self::assertSame($foo1, $bar1->foo);
        self::assertSame($foo2, $bar2->foo);
    }

    public function testPropertiSingletons () {
        $helloservice1 = $this->app->make(HelloServices::class);
        $helloservice2 = $this->app->make(HelloServices::class);

        self::assertSame($helloservice1, $helloservice2);
        self::assertEquals('Hello KING', $helloservice1->hello('KING'));
    }

    public function testEmpty () {
        self::assertTrue(true);
    }

}
