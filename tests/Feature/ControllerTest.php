<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ControllerTest extends TestCase
{
    public function testHelloController() {
        $this->get('/hello-controller/KingAbdi')
            ->assertSeeText('Hello KingAbdi');
    }


    public function testRequest() {
        $this->get('/hello-controller/request', [
            'Accept' => 'text/plain',
        ])
        ->assertSeeText('hello-controller/request')
            ->assertSeeText('http://localhost/hello-controller/request')
            ->assertSeeText('GET')
            ->assertSeeText('Symfony');
    }


    public function testInput(){
        $this->get('/input/hello?name=KingAbdi')
            ->assertSeeText('Hello KingAbdi');
        $this
            ->post('/input/hello', ['name' => 'KingAbdi'])
            ->assertSeeText('Hello KingAbdi');
    }

    public function testNestedInput(){
        $this
            ->post('/input/hello/last', ['name' => [
                'first' => 'King Abdi',
                'last' => 'ganteng'
                ]])
            ->assertSeeText('Hello ganteng');
    }

    public function testHelloInput(){
        $this
            ->post('/input/hello/input',  ['name' => [
                'first' => 'King Abdi',
                'last' => 'ganteng'
                ]])
            ->assertSeeText('name')->assertSeeText('first')->assertSeeText('King Abdi')->assertSeeText('last')->assertSeeText('ganteng');
    }

    public function testHelloArray(){
        $this
            ->post('/input/hello/array',  ['products' => [
                [
                    'name' => 'Samsung',
                    'price' => 3000
                ],
                [
                    'name' => 'Iphone',
                    'price' => 5000
                ],
                [
                    'name' => 'Redmi',
                    'price' => 2000
                ],
                ]])
            ->assertSeeText('Samsung')->assertSeeText('Iphone')->assertSeeText('Redmi');
    }    
    
    public function testInputType(){
        $this
            ->post('/input/input-type', [
                'name' => 'King Abdi',
                'married' => 'true',
                'birth_date' => '1990-01-01'
                ])
            ->assertSeeText("King Abdi")
            ->assertSeeText("true")
            ->assertSeeText("1990-01-01");
    }

    public function testInputOnly(){
        $this
            ->post('/input/input-only', [
                'name' => [
                    'first' => 'King',
                    'last' => 'Abdi'
                ],
                'age' => 30,
                'admin' => true
                ])
            ->assertSeeText("King")
            ->assertSeeText("Abdi")
            ->assertDontSeeText("age")
            ->assertDontSeeText("admin");
    }
    public function testInputExcept(){
        $this
            ->post('/input/input-except', [
                'name' => [
                    'first' => 'King',
                    'last' => 'Abdi'
                ],
                'age' => 30,
                'admin' => true
                ])
            ->assertSeeText("King")
            ->assertSeeText("Abdi")
            ->assertSeeText("age")
            ->assertDontSeeText("admin");
    }

    public function testDemoMerge(){
        $this
            ->post('/input/input-merge', [
                'name' => [
                    'first' => 'King',
                    'last' => 'Abdi'
                ],
                'age' => 30,
                'admin' => true
                ])
            ->assertSeeText("King")
            ->assertSeeText("Abdi")
            ->assertSeeText("age")
            ->assertSeeText("false");
    }
}