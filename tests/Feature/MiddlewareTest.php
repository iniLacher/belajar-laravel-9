<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MiddlewareTest extends TestCase
{
    public function testInvalid() {
        $this->get('/middleware/api')
            ->assertStatus(401)
            ->assertSeeText('Unauthorized');
    }

    public function testValid() {
        $this->withHeaders([
            'X-API-KEY' => 'contoh-api-key'
        ])->get('/middleware/api')
            ->assertStatus(200)
            ->assertSeeText('ok');
    }

    public function testInvalid2() {
        $this->get('/middleware/group')
            ->assertStatus(401)
            ->assertSeeText('Unauthorized');
    }

    
    public function testValid2() {
        $this->withHeaders([
            'X-API-KEY' => 'contoh-api-key'
        ])->get('/middleware/group')
            ->assertStatus(200)
            ->assertSeeText('GROUP kingabdi');
    }

    public function testWithParam() {
        $this->withHeaders([
            'X-API-KEY' => 'iniparam'
        ])->get('/middleware/withparam')
            ->assertStatus(200)
            ->assertSeeText('ini wwith param');
    }

    
    
}
