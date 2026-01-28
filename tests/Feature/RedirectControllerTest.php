<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RedirectControllerTest extends TestCase
{
    public function testRedirectFrom() {
        $this->get('/redirect/from')
            ->assertRedirect('/redirect/to');
    }

    public function testRedirectTo() {
        $this->get('/redirect/to')
            ->assertSeeText('redirect to');
    }

    public function testRedirectName() {
        $this->get('/redirect/name')
            ->assertRedirect('/redirect/hello/King%20Abdi');
        
        $this->get('/redirect/hello/King Abdi')
            ->assertSeeText('Hello King Abdi from redirect by name route');
    }

    public function testRedirectAction() {
        $this->get('/redirect/action')
            ->assertRedirect('/redirect/hello/King%20Abdi');
    }

    public function testRedirectAway() {
        $this->get('/redirect/king-abdi') 
            ->assertRedirect('https://697a2024f45ee73d96b2c457--sweet-dieffenbachia-db9fb2.netlify.app/');

    }
}
