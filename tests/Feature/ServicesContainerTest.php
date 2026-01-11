<?php

namespace Tests\Feature;

use App\Data\Car;
use App\Data\Person;
use App\Data\Foo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ServicesContainerTest extends TestCase
{
    public function testServiceContainer()
    {
     $foo = $this->app->make(Foo::class);
     $foo2 = $this->app->make(Foo::class);

     self::assertEquals("foo", $foo->foo());
     self::assertEquals("foo", $foo2->foo());
     self::assertNotSame($foo, $foo2);
    }


    public function testBind() {
        
        $this->app->bind(Person::class, function($app) {
            return new Person("abdi", "rohman");
        });

        $person1 = $this->app->make(Person::class);
        $person2 = $this->app->make(Person::class); 
        self::assertEquals("abdi", $person1->firstName);
        self::assertEquals("abdi", $person2->firstName);
        self::assertNotSame($person1, $person2);
    }

    public function testCar (){
        $this->app->bind(Car::class, function($app) {
            return new Car("Toyota", "Avanza");
        });
        $iniBrand = $this->app->make(Car::class);
        self::assertEquals("Toyota", $iniBrand->brand);

        //ini buat blueprint baru
        $this->app->bind(Car::class, function($app) {
            return new Car("Honda", "Civic");
        });
        $car1 = $this->app->make(Car::class);
        $car2 = $this->app->make(Car::class);
        self::assertEquals("Honda", $car1->brand);
        self::assertEquals("Honda", $car2->brand);
    }
}