<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class FileControllerTest extends TestCase
{
    public function testUpload(){
        $image = UploadedFile::fake()->image('kingabdi.jpg');
        //membuat file gambar palsu dengan nama kingabdi.jpg

        $this->post('/file/upload', [
            'picture' => $image,
        ])->assertSeeText('OK :kingabdi.jpg');
        //melakukan request POST ke /file/upload dengan mengirim file gambar palsu
    }
}
