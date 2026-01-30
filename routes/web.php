<?php

use App\Exceptions\ValidationExeption;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FormController;
use App\Http\Middleware\VerifyCsrfToken;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\InputController;
use App\Http\Middleware\ContohMiddleware;
use App\Http\Controllers\CookieController;
use App\Http\Controllers\SessionController;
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

Route::prefix('/input')->group(function() {
    Route::get('/hello', [InputController::class, 'input']);
    Route::post('/hello/last', [InputController::class, 'helloFirstName']);
    Route::post('/hello/input', [InputController::class, 'helloInput']);
    Route::post('/hello/array', [InputController::class, 'helloArray']);
    Route::post('/input-type', [InputController::class, 'inputType']);
    Route::post('/input-only', [InputController::class, 'inputOnly']);
    Route::post('/input-except', [InputController::class, 'inputExcept']);
    Route::post('/input-merge', [InputController::class, 'demoMerge']);
    Route::post('/hello', [InputController::class, 'input']);
});

Route::post('/file/upload', [FileController::class, 'upload'])
->withoutMiddleware([VerifyCsrfToken::class]);

Route::prefix('/response')->group(function() {
    Route::get('/hello', [ResponseController::class, 'response']);
    Route::get('/header', [ResponseController::class, 'headerResponse']);
    Route::get('/file', [ResponseController::class, 'responseFile']);
    Route::get('/download', [ResponseController::class, 'responseDownload']);
    Route::get('/view', [ResponseController::class, 'responseView']);
    Route::get('/json', [ResponseController::class, 'responseJson']);
});


Route::controller(CookieController::class)->group(function() {
Route::prefix('/cookie')->group(function() {
     Route::get('/set', 'createCookie');
     Route::get('/get', 'getCookie');
     Route::get('/delete', 'deleteCookie');
  });
});

Route::prefix('/redirect')->group(function() {
    Route::get('/from', [RedirectController::class, 'redirectFrom']);
    Route::get('/to', [RedirectController::class, 'redirectTo']);
    Route::get('/name', [RedirectController::class, 'redirectName'])->name('redirect-name');
    Route::get('/hello/{name}', [RedirectController::class, 'redirectHello'])->name('redirect-hello');
    Route::get('/action', [RedirectController::class, 'redirectAction'])->name('redirect-action');
    Route::get('/king-abdi', [RedirectController::class, 'redirectAway']);
});



Route::get('/middleware/api', function(){
    return 'ok';
})->middleware(['contoh:contoh-api-key,401']);
Route::get('/middleware/group', function(){
    return 'GROUP kingabdi';
})->middleware(['kingabdi']);
Route::get('/middleware/withparam', function(){
    return 'ini wwith param';
    })->middleware('contoh:iniparam,500');

Route::get('/form', [FormController::class, 'form']);
Route::post('/form', [FormController::class, 'submitForm']);

Route::get('/session/create', [SessionController::class, 'createSession']);
Route::get('/session/get', [SessionController::class, 'getSession']);

Route::get('/error/sample', function(){
    throw new \Exception('ini error banget, pokoknya errrrrruuuuoorrr');
});
Route::get('/error/manual', function(){
    report(new Exception('ini sample manual error'));
});

Route::get('/error/validation', function(){
    throw new \App\Exceptions\ValidationExeption('validation error');
});

Route::get('/abort/404', function(){
    abort(404);
});
Route::get('/abort/500', function(){
    abort(500);
});
Route::get('/abort/403', function(){
    abort(403);
});
Route::get('/abort/400', function(){
    abort(400);
});