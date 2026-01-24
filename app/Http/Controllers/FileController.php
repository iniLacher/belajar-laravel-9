<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FileController extends Controller
{
    public function upload(Request $request): string {
        $picture = $request->file('picture');
        //ambil file dari form yang nama inputnya picture
        
        $picture->storePubliclyAs('pictures', $picture->getClientOriginalName(), 'public');
        //simpan file ke storage/app/public/pictures, dengan nama asli file,simpan secara public

        return "OK :". $picture->getClientOriginalName();
        //kembalikan response OK :nama file aseliii
    }
}
