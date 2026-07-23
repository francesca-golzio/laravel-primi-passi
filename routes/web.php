<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $saluto = 'Hello World!';
   
    return view('home', compact('saluto'));
    // return view('home')->with('saluto', 'Hellooo world!');
    // return view('home', ['saluto'=> 'Hello world!']);
})->name('home');

Route::get('/about', function () {

    return view('about');

})->name('about');

Route::get('/contact', function () {

    return view('contact');
    
})->name('contact');
