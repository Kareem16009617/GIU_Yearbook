<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\StudentController;

// One line creates five routes. PUT and PATCH both point to update.
Route::apiResource('students', StudentController::class);

// The photo is a sub-resource: a file travels as multipart/form-data, which PHP does not read on PUT.
Route::post('students/{student}/photo', [StudentController::class, 'uploadPhoto']);
