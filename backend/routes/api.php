<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->controller(\App\Http\Controllers\AuthController::class)->group(function () {
        Route::post('login', 'login');
        Route::post('logout', 'logout')->middleware('auth:sanctum');
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::prefix('forms')->controller(App\Http\Controllers\FormController::class)->group(function () {
            Route::post('', 'createForm');
            Route::get('', 'getForm');
            Route::get('/{form:slug}', 'detailForm');
        });
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::prefix('forms')->controller(App\Http\Controllers\QuestionController::class)->group(function () {
            Route::post('{form_slug}/questions', 'addQuestion');
            Route::delete('{form_slug}/questions/{question_id}', 'removeQuestion'); 
        });
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::prefix('forms')->controller(App\Http\Controllers\ResponseController::class)->group(function () {
            Route::post('{form_slug_static}/responses', 'submitResponse');
            Route::get('{form_slug_static}/responses', 'getAll');
        });
    });
});
