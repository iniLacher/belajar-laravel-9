<?php

namespace App\Http\Controllers;

use dump;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CookieController extends Controller
{
    public function createCookie(Request $request): Response{
        $cek = response('Hello Cookie') 
            ->cookie('author', 'King Abdi', 60, '/') 
            ->cookie('isMember', 'true', 1000, '/'); 

        
        return $cek;
    }


    public function getCookie(Request $request): JsonResponse {
        return response()
            ->json([
                'author' => $request->cookie('author', 'guest'),
                'isMember' => $request->cookie('isMember', 'false')
            ]);
    }

    public function deleteCookie(Request $request): Response {
        return response('Delete Cookie success')
            ->withoutCookie('author')
            ->withoutCookie('isMember');

        
    }
}
