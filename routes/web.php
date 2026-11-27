<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bonjour', function () {
    $nom = 'Murie';

    return view('bonjour', ['nom' => $nom]);
});