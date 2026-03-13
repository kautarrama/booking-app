<?php

use App\Models\Unit;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome', compact('units'));
// });

Route::get('/', function () {
    $units = Unit::all()->sortBy(function ($value, $key) {
        return $value;
    });

    return view('basepage', compact('units'));
});
