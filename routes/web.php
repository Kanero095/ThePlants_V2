<?php

use App\Http\Controllers\BackendController;
use App\Http\Controllers\viewcontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/home');
});

Route::get('/home',[viewcontroller::class, 'home']);
Route::get('/plant',[viewcontroller::class, 'index_plant']);
Route::get('/preserve-plant',[viewcontroller::class, 'preserve']);
Route::get('/about',[viewcontroller::class, 'about']);

route::post('/upload',[BackendController::class, 'upload'])->name('ckeditor.upload');
Route::post('/preserve-plant',[BackendController::class,'form'])->name('form_preserve');
