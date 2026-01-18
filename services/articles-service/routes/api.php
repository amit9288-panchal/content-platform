<?php

use App\Http\Controllers\Api\v1\ArticleController;

Route::prefix('v1')
    ->middleware('api.auth')
    ->group(function () {
        Route::get('articles', [ArticleController::class, 'index']);
        Route::get('articles/{uuid}', [ArticleController::class, 'show']);
        Route::post('articles', [ArticleController::class, 'store']);
        Route::put('articles/{uuid}', [ArticleController::class, 'update']);
        Route::delete('articles/{uuid}', [ArticleController::class, 'destroy']);
    });


