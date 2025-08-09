<?php

use App\Models\TaskController;
use App\Http\Controllers\TaskControllerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/Task',[TaskControllerController::class,'index']);
Route::post('/Task',[TaskControllerController::class,'store']);
Route::put('/Task/{id}',[TaskControllerController::class,'update']);
Route::delete('/Task/{id}',[TaskControllerController::class,'destroy']);
