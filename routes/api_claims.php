<?php

use App\Http\Controllers\Api\Claims\ClaimUtilityController;
use Illuminate\Support\Facades\Route;

Route::prefix('claims')->as('api.claims.')->middleware('auth:api')->group(function () {
    Route::get('statuses', [ClaimUtilityController::class, 'statuses']);
    Route::get('attachment-types', [ClaimUtilityController::class, 'attachmentTypes']);
    Route::get('{claim}/download/{attachment}', [ClaimUtilityController::class, 'download']);
});
