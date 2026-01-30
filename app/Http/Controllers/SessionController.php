<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function createSession(Request $request) {
        $request->session()->put('name', 'KingAbdi');
        $request->session()->put('isMember', 'true');
        return 'Session created';
    }

    public function getSession(Request $request) {
        $name = $request->session()->get('name', 'Guest');
        $isMember = $request->session()->get('isMember', 'false');
        return "Name : $name, Is Member : $isMember";

    }
}
