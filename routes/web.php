<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $saluto = 'Hello World!';
   
    return view('home', compact('saluto'));
    // return view('home')->with('saluto', 'Hellooo world!');
    // return view('home', ['saluto'=> 'Hello world!']);
});

Route::get('/about', function () {

    return view('about');

});

Route::get('/contact', function () {

    return view('contact');
    
});
