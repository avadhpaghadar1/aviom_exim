<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::view('/export-guide', 'pages.export-guide')->name('export-guide');

Route::view('/import-guide', 'pages.import-guide')->name('import-guide');

Route::view('/trade-compliance', 'pages.trade-compliance')->name('trade-compliance');
