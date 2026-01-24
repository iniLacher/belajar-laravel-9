<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ResponseControllerTest extends TestCase
{
    public function testResponseController() {
        $this->get('/response/hello')
            ->assertStatus(200)
            ->assertSeeText('Hello Response');
    }


    public function testHeader() {
        $this->get('/response/header')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/json')
            ->assertHeader('App', 'Belajar Laravel')
            ->assertHeader('Author', 'King Abdi')
            ->assertSeeText('King Abdi')
            ->assertSeeText('Laravel Developer')
            ->assertSeeText('Fullstack Developer');
    }
}
