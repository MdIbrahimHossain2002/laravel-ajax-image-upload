<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageUploadController;


Route::get('/',[ImageUploadController::class,'image_upload'])->name('image.upload');
Route::post('/store',[ImageUploadController::class,'image_store'])->name('image.store');