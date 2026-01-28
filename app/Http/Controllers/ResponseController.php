<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;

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

    public function responseView(Request $request): Response {
        return response()
        ->view('hello', [
            'name' => 'Response View King Abdi'
        ]);
    }

    public function responseJson(Request $request): JsonResponse {
        $body = [
            'author' => 'King Abdi',
            'jabatan' => 'Laravel Developer',
            'keahlian' => 'Fullstack Developer'
        ];

        return response()
            ->json($body);
    }

    public function responseFile(Request $request): BinaryFileResponse {
        
        return response()
            ->file(storage_path('app/public/pictures/kingabdi.png'));
    }

    public function responseDownload(Request $request): BinaryFileResponse {
        
        return response()
            ->download(storage_path('app/public/pictures/kingabdi.png'), 'king-abdi.png');
    }

}
