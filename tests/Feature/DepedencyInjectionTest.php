<?php

namespace Tests\Feature;

use App\Data\Foo;
use App\Data\Bar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DepedencyInjectionTest extends TestCase
{
   public function testDI() {
    $foo = new Foo();
    $bar = new Bar($foo);

    self::assertEquals("foo and bar", $bar->bar());
   }
}
