<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::get('/king', function() {
    return 'Hai king abdii keep going dude';
})->name('home.king');

Route::get('/belajar', function() {
    return 'heeeh lek sinau yo';
});

Route::redirect('/kong', '/king');

Route::fallback(function() {
    return 'Page not Found 404 by route fallback King Abdi';
})->name('fallback');

Route::view('/hello', 'hello', ['name' => 'King Abdi'])->name('hello');


// ini kalo pake closure harus menggunakasn get dulu baru return view 
Route::get('/hello-again',  function() {
    return view('hello', [
        'name' => 'udiiin, lagi lagi '
    ]);
});

Route::get('hello/sayooi', function() {
    return view('hello.sayooi', [
        'call' => 'OII'
    ]);
});

Route::get('/product/{product}/items/{items}', function($productId, $itemsId) {
    return "Product $productId, Item $itemsId";
})->name('product.item');

Route::get('/brand/{id}', function($brandId) {
    return "Brand : " . $brandId;
})->where('id', '[0-9]+')->name('brand.detail');

Route::get('/brand/{id?}', function($brandId = '404') {
    return "Brand : " . $brandId;
})->where('id', '[0-9]+')->name('brand.detail.optional');

Route::get('/name/kingabdi', function() {
    return "coflict : kingabdi";  
});

Route::get('/name/{name}', function($name) {
    return "Name : " . $name;
})->name('name.detail');

// Route pertama - TETAP (ini yang punya nama)
Route::get('/product/{id}', function($id) {
    return "Product id : " . $id;
})->name('product.detail');

// Route kedua - GANTI PATH-nya biar gak duplicate
Route::get('/product-link/{id}', function($id){
    $link = route('product.detail', ['id' => $id]); // Parameter pakai 'id'
    return "Product id : $id, link : $link";
});

// Route ketiga - GANTI PATH-nya juga
Route::get('/redirect-prod/{id}', function($id){
    $link = route('product.detail', ['id' => $id]); // Parameter pakai 'id'
    return "Product id : $id, link : $link";
});


Route::get('/helloController/{name}', [HelloController::class, 'hello']);