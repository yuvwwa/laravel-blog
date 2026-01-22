<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index']);

Route::resource('posts', PostController::class);

Route::post('posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::patch('comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
Route::patch('comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');