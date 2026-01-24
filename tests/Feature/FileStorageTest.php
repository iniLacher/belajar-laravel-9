<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileStorageTest extends TestCase
{
    public function testStorage() {
        $fileSystem = Storage::disk('local');
        $fileSystem->put('file.txt', 'ini isi filenya si file.txt');
        $isiFileOrContent = $fileSystem->get('file.txt');
        $this->assertEquals('ini isi filenya si file.txt', $isiFileOrContent);
    }

    public function testPublicStorage() {
        $fileSystem = Storage::disk('public');
        $fileSystem->put('file.txt', 'ini isi filenya si file.txt');
        $isiFileOrContent = $fileSystem->get('file.txt');
        $this->assertEquals('ini isi filenya si file.txt', $isiFileOrContent);
    }
}
