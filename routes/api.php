<?php

use App\Http\Controllers\Api\ClientProjectController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('client-projects', ClientProjectController::class);
});
