<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserController;
Route::post('/posts', [PostController::class, 'store']);

//Get Data
Route::get('/posts/{id}',[PostController::class,'index']);
//update data
Route::put('/posts/{id}',[PostController::class,'update']);
//delete data
Route::delete('/posts/{id}',[PostController::class,'destroy']);
//comment
Route::post('/posts/{post_id}/comments',[CommentController::class,'storeComment']);
//Authentication
Route::post('/register',[UserController::class,'register']);
Route::get('/users',[UserController::class,'index']);

