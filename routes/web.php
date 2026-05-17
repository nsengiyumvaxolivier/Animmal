<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\animal_controller;
Route::post('/add-animal',[animal_controller::class,'insert']);
Route::get('/',[animal_controller::class,'select']);
Route::get('/delete-animal/{id}',[animal_controller::class,'remove']);
Route::get('/update-animal/{id}',[animal_controller::class,'update']);
Route::put('/update/{id}',[animal_controller::class,'edit']);

Route::get('/insert', function () {
    return view('insert');
});
