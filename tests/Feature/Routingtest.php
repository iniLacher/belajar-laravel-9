<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class Routingtest extends TestCase
{
    public function testGet() {
        $this->get('/king')
            ->assertStatus(200)
            ->assertSeeText('Hai king abdii keep going dude');

        $this->get('/belajar')
            ->assertStatus(200)
            ->assertSeeText('heeeh lek sinau yo');
    }

    public function testRedirect() {
        $this->get('/kong')
            ->assertRedirect('/king');
    }

    public function testFallback() {
        $this->get('/tidakada')
            ->assertStatus(200)
            ->assertSeeText('Page not Found 404 by route fallback King Abdi');
    }

    public function testRouteParameter() {
        $this->get('/product/1') 
            ->assertSeeText('Product id : 1');
        $this->get('/product/2') 
            ->assertSeeText('Product id : 2');


        $this->get('/product/2/items/uuu')
            ->assertSeeText('Product 2, Item uuu');

    }

    public function testRegex () {
        $this->get('/brand/1212')
        ->assertSeeText('Brand : 1212');
    }

    public function testOptionalParameter() {
        $this->get('/brand/0202')
            ->assertSeeText('Brand : 0202');
        $this->get('/brand/')
            ->assertSeeText('Brand : 404');
    }

    public function testConflictRoute() {

        $this->get('/name/someone')
            ->assertSeeText('Name : someone');

        $this->get('/name/kingabdi')
            ->assertSeeText('coflict : kingabdi');
        
    }


    public function testNamedRoute() {
    // Test route product-link
    $this->get('/product-link/55')
        ->assertSeeText('Product id : 55,link : http://localhost/product/55');
    }
}
