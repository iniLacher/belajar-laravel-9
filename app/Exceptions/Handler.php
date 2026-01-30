<?php

namespace App\Exceptions;

use dump;
use Throwable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Exceptions\ValidationExeption;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        \App\Exceptions\ValidationExeption::class
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            dump($e);
            return false;//jika pengen berhenti di sini dan tidak mengeksekusi reportable di bawah
        });
        $this->renderable(function (ValidationExeption $exption,Request $request) {
            return response('Bad Request', 400);
        });
    }
}
