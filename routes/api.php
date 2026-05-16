<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\V1\PostApiController;


Route::prefix('V1')->group(function () {
    Route::apiResource("post", PostApiController::class);
});