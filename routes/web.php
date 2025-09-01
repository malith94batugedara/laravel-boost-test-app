<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\TestController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\TestResultController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('tests', TestController::class);
Route::resource('questions', QuestionController::class);
Route::resource('answers', AnswerController::class);
Route::resource('results', TestResultController::class)->only(['index', 'show', 'create', 'store', 'destroy']);
