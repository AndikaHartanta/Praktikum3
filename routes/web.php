<?php

use Illuminate\Support\Facades\Route;

Route::get('/app', function () {
    return view('app');
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/buku', function () {
    return view('buku');
});