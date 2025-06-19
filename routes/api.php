<?php

    use App\Http\Controllers\Api\AuthenticatedController;
use App\Http\Controllers\api\ProjectController;
use App\Http\Controllers\api\ProjectMemberController;
use Illuminate\Support\Facades\Route;


    //Auth
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthenticatedController::class, 'store']);
    });

    
    Route::middleware('jwt.verify')->group(function () {
        Route::prefix('project')->group(function () {
            Route::get('/', [ProjectController::class, 'getData']);
            Route::get('/member', [ProjectMemberController::class, 'getData']);
        });

        Route::post('/logout', [AuthenticatedController::class, 'logout']);
    });
?>