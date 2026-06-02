<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('insurance');
});

Route::get('/insurance', function () {
    return view('insurance');
})->name('insurance.wizard');
