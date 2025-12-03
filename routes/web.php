<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-edit-delete', function () {
    return view('test-edit-delete');
});
