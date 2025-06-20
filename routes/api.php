<?php

    use App\Http\Controllers\Api\AuthenticatedController;
    use App\Http\Controllers\Api\ProjectController;
    use App\Http\Controllers\Api\ProjectMemberController;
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