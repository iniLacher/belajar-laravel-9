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


    public function hello(Request $request, string $name): string {
        $request->path();
        return $this->helloService->hello($name);
    }

    public function request(Request $request) {
      return $request->path() .PHP_EOL.
             $request->url() .PHP_EOL.
             $request->method() .PHP_EOL.
             $request->header('User-Agent') .PHP_EOL;
    }
}