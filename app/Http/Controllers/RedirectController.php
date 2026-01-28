<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function redirectTo(Request $request){
        return 'redirect to';
    }

    public function redirectFrom(Request $request):RedirectResponse{
        return redirect('/redirect/to');
    }


    public function redirectName():RedirectResponse{
        return redirect()->route('redirect-hello', ['name' => 'King Abdi']);
    }

    public function redirectHello(string $name): string {
        return "Hello $name from redirect by name route";
    }

    public function redirectAction():RedirectResponse{
        return redirect()->action([RedirectController::class, 'redirectHello'], ['name' => 'King Abdi']);
    }

    public function redirectAway():RedirectResponse {
        return redirect()->away('https://697a2024f45ee73d96b2c457--sweet-dieffenbachia-db9fb2.netlify.app/');
    }
}
