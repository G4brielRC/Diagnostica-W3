<?php

use Illuminate\Support\Facades\Route;

// Rota para a página inicial
Route::get('/', function () {
    return view('home');
});

// Rota para a página de times
Route::get('/times', function () {
    return view('times');
});

// Rota para a página da tabela
Route::get('/tabela', function () {
    return view('tabela');
});

// Rota para o formulário de contato
Route::get('/form', function () {
    return view('form');
});
