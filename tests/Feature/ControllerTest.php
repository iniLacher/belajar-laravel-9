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
}