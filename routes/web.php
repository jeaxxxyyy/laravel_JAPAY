<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
}) -> name('welcome');

Route::get('/', function () {
    return view('Home');
}) -> name('Home');

Route::get('/', function () {
    return view('Shop');
}) -> name('Shop');

Route::get('/', function () {
    return view('Cart');
}) -> name('Cart');
