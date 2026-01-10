<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ContohTest extends TestCase
{
   public function testContohConfig() {
    $authorFirst = config('contoh.author.first');
    $authorLast = config('contoh.author.last');
    $email = config('contoh.email');
    $umur = config('contoh.umur');

    self::assertEquals('king', $authorFirst);
    self::assertEquals('abdi', $authorLast);
    self::assertEquals('kingabdi@example.com', $email);
    self::assertEquals(21, $umur);
   }
}
