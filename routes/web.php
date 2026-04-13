<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\VideoDownloadController;
use App\Http\Controllers\AmeerController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RadioController;

// Route::get('/', [VideoDownloadController::class,'index'])->name('home');

// // AJAX request to fetch video info
// Route::post('/fetch-video', [VideoDownloadController::class,'fetchVideo'])->name('video.fetch');

// // AJAX poll for processed video status
// Route::get('/video-status/{video}', [VideoDownloadController::class,'checkStatus'])->name('video.status');
// Route::get('/',[AmeerController::class,'index'])->name('home');
// Route::resource('ameer',AmeerController::class);
// //car
// Route::get('/',[CarController::class,'index'])->name('home');
// Route::resource('car',CarController::class);
// //post
// Route::get('/',[PostController::class,'index'])->name('home');
// Route::resource('post',PostController::class);

Route::get('/',[RadioController::class,'index'])->name('home');
Route::resource('radio',RadioController::class);