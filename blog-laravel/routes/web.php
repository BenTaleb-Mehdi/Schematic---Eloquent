<?php

use App\Http\Controllers\ControllerTesting;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/test', [ControllerTesting::class, 'testEagerLoading']);