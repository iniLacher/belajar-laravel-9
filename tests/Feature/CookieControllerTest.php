<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CookieControllerTest extends TestCase
{
    public function testSetCookie() {
        $this->get('/cookie/set')
            ->assertCookie('author', 'King Abdi')
            ->assertCookie('isMember', 'true');
    }

    public function testGetCookie() {
        $this->withCookies([
            'author' => 'King Abdi',
            'isMember' => 'true'
        ])->get('/cookie/get')
            ->assertJson([
                'author' => 'King Abdi',
                'isMember' => 'true'
            ])
            ->assertOK('okeasdsadsa');
    }

    public function testDeleteCookie() {
        $this->get('/cookie/delete')
            ->assertSeeText('Delete Cookie success');
    }
}
