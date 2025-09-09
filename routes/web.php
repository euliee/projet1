<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
route::get('/exemple', function (){
echo 'ceci est un exemple';
});