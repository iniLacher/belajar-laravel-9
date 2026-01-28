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

    public function testResponseView() {
        $this->get('/response/view')
            ->assertStatus(200)
            ->assertSeeText('Response View King Abdi');
    }

    public function testResponseJson() {
        $this->get('/response/json')
            ->assertStatus(200)
            ->assertJson([
                'author' => 'King Abdi',
                'jabatan' => 'Laravel Developer',
                'keahlian' => 'Fullstack Developer'
            ]);
    }

    public function testResponseFile() {
        $this->get('/response/file')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'image/png');
    }


    public function testResponseDownload() {
        $this->get('/response/download')
            ->assertStatus(200)
            ->assertDownload('king-abdi.png');
    }
}