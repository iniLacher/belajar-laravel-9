<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EnvironmentTest extends TestCase
{
    public function testGetEnv(){
    $belajar = env('belajar');
    self::assertEquals('laravel', $belajar);
   }

   public function testDefaultEnv(){
    $author = env('author', 'KingAbdi');
    self::assertEquals('KingAbdi', $author);
   }



    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_example()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
