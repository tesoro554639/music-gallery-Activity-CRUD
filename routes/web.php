<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MusicController;
use App\Http\Controllers\SubmissionController;

Route::redirect('/', '/music');

Route::get('/music', [MusicController::class, 'index'])->name('music.index');
Route::resource('musics', MusicController::class);
