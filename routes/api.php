<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserController;
// Book store project
use App\Http\Controllers\CategoryController;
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
Route::post('/login',[UserController::class,'login']);


// Book store project
Route::prefix('v1')->group(function(){
    Route::apiResource('categories', CategoryController::class);
});
