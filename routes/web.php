<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/index.html', function () {
    return view('index');
});

Route::get('/login.html', function () {
    return view('login');
});

Route::get('/register.html', function () {
    return view('register');
});

Route::get('/tables.html', function () {
    return view('tables');
});

Route::get('/charts.html', function () {
    return view('charts');
});

Route::get('/404.html', function () {
    return view('404');
});

Route::get('/blank.html', function () {
    return view('blank');
});

Route::get('/buttons.html', function () {
    return view('buttons');
});

Route::get('/cards.html', function () {
    return view('cards');
});











