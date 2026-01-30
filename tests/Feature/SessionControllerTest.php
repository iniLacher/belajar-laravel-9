<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SessionControllerTest extends TestCase
{
    public function testSessionCreate() {
        $this->get('/session/create')
            ->assertStatus(200)
            ->assertSeeText('Session created')
            ->assertSessionHas('name', 'KingAbdi')
            ->assertSessionHas('isMember', 'true');
    }

    public function testGetSession () {
        $this->withSession([])
                ->get('/session/get')
                ->assertSeeText('Name : Guest, Is Member : false');

                
        $this->withSession(['name' => 'KingAbdi', 'isMember' => 'true'])
        ->get('/session/get')
            ->assertStatus(200)
            ->assertSeeText('Name : KingAbdi, Is Member : true');

        
    }
}
