<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pene', function() {
    return "SU PUTA MADRE";
})->middleware('auth.basic');