<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::post('/posts', [PostController::class, 'store']);

//Get Data
Route::get('/posts/{id}',[PostController::class,'index']);
//update data
Route::put('/posts/{id}',[PostController::class,'update']);
//delete data
Route::delete('/posts/{id}',[PostController::class,'destroy']);
//comment
Route::post('/posts/{post_id}/comments',[PostController::class,'comment']);
