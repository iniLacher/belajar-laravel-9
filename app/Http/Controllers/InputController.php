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

    public function InputType(Request $request): string{
        $name = $request->input('name');
        $married = $request->Boolean('married');
        $birth_date = $request->Date('birth_date', 'Y-m-d');

        return json_encode([
            'name' => $name,
            'married' => $married,
            'birth_date' => $birth_date->format('Y-m-d'),
        ]);
    }

    public function InputOnly(Request $request): string{
        $input = $request->only(['name.first', 'name.last']);
        return json_encode($input);
    }

    public function InputExcept(Request $request): string{
        $input = $request->except(['admin']);
        return json_encode($input);
    }

    public function demoMerge(Request $request): string {
        $request->merge(['admin' => false]);
        $user = $request->input();
        return json_encode($user);
    }
}
