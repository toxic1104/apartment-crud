<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FlatsController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard',[FlatsController::class,'dashboard']);
Route::get('/add',[FlatsController::class,'add'])->name('add');
Route::post('/save',[FlatsController::class,'save'])->name('save');
Route::get('/view',[FlatsController::class,'view'])->name('view');
Route::get('/edit/{id}',[FlatsController::class,'edit'])->name('edit');
Route::post('/update/{id}',[FlatsController::class,'update'])->name('update');
Route::get('/delete/{id}',[FlatsController::class,'delete'])->name('delete');