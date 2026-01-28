<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EncryptTest extends TestCase
{
    public function testCrypt(){
        $encrypt = Crypt::encrypt('King Abdi');
        $decrypt = Crypt::decrypt($encrypt);

        $this->assertEquals('King Abdi', $decrypt);
        
    }
}
