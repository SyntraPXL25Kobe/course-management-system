<?php

use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CourseController::class, 'index']);
Route::get('/addcourse', function () {
    return view('addCourse');
});
Route::post('/addcourse', [CourseController::class, 'store']);
