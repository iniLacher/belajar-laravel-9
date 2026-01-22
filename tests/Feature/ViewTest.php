<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ViewTest extends TestCase
{
    public function testView () {
        $this->get('/hello')
            ->assertStatus(200)
            ->assertSeeText('Welcome Back King King Abdi');

        $this->get('/hello-again')
            ->assertStatus(200)
            ->assertSeeText('Welcome Back King udiiin, lagi lagi ');
    }

    public function testViewNested () {
        $this->get('hello/sayooi')
            ->assertStatus(200)
            ->assertSeeText('OII');
    }

    public function testWithoutRute() {
        $this->view('hello', ['name' => 'King Abdi'])
            ->assertSeeText('Welcome Back King King Abdi');
    }
}
