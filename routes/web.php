<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/times', function () {
    return view('times');
});

Route::get('/tabela', function () {
    return view('tabela');
});

Route::get('/form', function () {
    return view('form');
});