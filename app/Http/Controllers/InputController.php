<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Nette\Utils\Json;

class InputController extends Controller
{
    public function input(Request $request): string {
        $name = $request->input('name');
        return "Hello " . $name;
    }

    public function helloFirstName(Request $request): string {
        $firstName = $request->input('name.last');
        return "Hello " . $firstName;
    }

    public function helloInput(Request $request): string {
        $input = $request->input();
        return json_encode($input);
    }

    public function helloArray(Request $request): string {
        $names = $request->input('products.*.name');
        return json_encode($names);
    }
}
