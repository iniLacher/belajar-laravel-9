<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileController;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\CookieController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ResponseController;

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

Route::get('/product/{id}', function($id) {
    return "Product id : " . $id;
})->name('product.detail');

Route::get('/product-link/{id}', function($id){
    $link = route('product.detail', ['id' => $id]);
    return "Product id : $id, link : $link";
});

Route::get('/redirect-prod/{id}', function($id){
    $link = route('product.detail', ['id' => $id]);
    return "Product id : $id, link : $link";
});

Route::get('/hello-controller/request', [HelloController::class, 'request']);
Route::get('/hello-controller/{name}', [HelloController::class, 'hello']);

Route::get('/input/hello', [InputController::class, 'input']);
Route::post('/input/hello', [InputController::class, 'input']);
Route::post('/input/hello/last', [InputController::class, 'helloFirstName']);
Route::post('/input/hello/input', [InputController::class, 'helloInput']);
Route::post('/input/hello/array', [InputController::class, 'helloArray']);
Route::post('/input/input-type', [InputController::class, 'inputType']);
Route::post('/input/input-only', [InputController::class, 'inputOnly']);
Route::post('/input/input-except', [InputController::class, 'inputExcept']);
Route::post('/input/input-merge', [InputController::class, 'demoMerge']);
Route::post('/file/upload', [FileController::class, 'upload']);
Route::get('/response/hello', [ResponseController::class, 'response']);
Route::get('/response/header', [ResponseController::class, 'headerResponse']);
Route::get('/response/file', [ResponseController::class, 'responseFile']);
Route::get('/response/download', [ResponseController::class, 'responseDownload']);
Route::get('/response/view', [ResponseController::class, 'responseView']);
Route::get('/response/json', [ResponseController::class, 'responseJson']);
Route::get('/cookie/set', [CookieController::class, 'createCookie']);
Route::get('/cookie/get', [CookieController::class, 'getCookie']);
Route::get('/cookie/delete', [CookieController::class, 'deleteCookie']);
Route::get('/redirect/from', [RedirectController::class, 'redirectFrom']);
Route::get('/redirect/to', [RedirectController::class, 'redirectTo']);
Route::get('/redirect/name', [RedirectController::class, 'redirectName'])->name('redirect-name');
Route::get('/redirect/hello/{name}', [RedirectController::class, 'redirectHello'])->name('redirect-hello');
Route::get('/redirect/action', [RedirectController::class, 'redirectAction'])->name('redirect-action');
Route::get('/redirect/king-abdi', [RedirectController::class, 'redirectAway']);