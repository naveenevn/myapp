<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InputController;


Route::get('/', function () {
    return view('index');
});

Route::post('/show',[InputController::class,'inputData']);