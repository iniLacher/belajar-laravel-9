<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ResponseController extends Controller
{
    public function response(Request $request): Response {
        return response("Hello Response");
    }

    public function headerResponse(Request $request): Response {
        $body = [
            'author' => 'King Abdi',
            'jabatan' => 'Laravel Developer',
            'keahlian' => 'Fullstack Developer'
        ];

        return response(json_encode($body), 200)
            ->header('Content-Type', 'application/json')
            ->withHeaders([
                'App' => 'Belajar Laravel',
                'Author' => 'King Abdi'
            ]);
    }
}
