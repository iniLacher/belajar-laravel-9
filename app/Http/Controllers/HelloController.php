<?php

namespace App\Http\Controllers;
use App\Services\HelloServices;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HelloController extends Controller
{
    private HelloServices $helloService;
     public function __construct(HelloServices $helloService) {
        $this->helloService = $helloService;
    }


    public function hello($name) {
        return $this->helloService->hello($name);
    }
}