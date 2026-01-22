<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ControllerTest extends TestCase
{
    public function testHelloController() {
        $this->get('/helloController/KingAbdi')
            ->assertSeeText('Hello KingAbdi');
    }
}