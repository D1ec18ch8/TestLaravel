<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\studentController;
use Illuminate\Routing\RouteUri;

Route::get('/students',[studentController::class, 'index']);

Route::get('/students/{id}',[studentController::class, 'show']);

Route::post('/students',[studentController::class, 'store']);

Route::put('/students/{id}',[studentController::class, 'update']);

Route::patch('/students/{id}',[studentController::class, 'updatePartial']);

Route::delete('/students/{id}',[studentController::class, 'destroy']);

///
Route::apiResource('posts',PostController::class);

Route::apiResource('comments',CommentController::class);
