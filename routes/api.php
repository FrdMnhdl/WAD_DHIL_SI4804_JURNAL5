<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlurayController;
use App\Http\Controllers\DvdController;
use App\Http\Controllers\CassetteController;
use App\Http\Controllers\VhsController;
use App\Http\Controllers\VinylController;
use App\Http\Controllers\DvdaudioController;
use App\Http\Controllers\AuthController;


/**
 * =============1================
 * unprotected routes for user registration and login
 */
route::post('/user', [AuthController::class,'user']);
route::post('/registration',[Authcontroller::class,'user']);
route::post('/login',[Authcontroller::class,'login']);



Route::middleware('auth:sanctum')->group(function () {
    /**
     * ============2================
     * user logout route
     */
route::post('/logout', [AuthController::class,'logout']);
route::post('/user', function (Request $request) {
    return $request->user();
});
    /**
     * ============4================
     * bluray API routes
     */
Route::apiResourcec('blurays', ItemsController::class);
    /**
     * ============5================
     * dvd API routes
     */
Route::apiResourcec('dvds', ItemsController::class);
    /**
     * 
     * ============6================
     * cassette API routes
     */
Route::apiResourcec('cassettes', ItemsController::class);
    /**
     * ============7================
     * vhs API routes
     */
Route::apiResourcec('vhss', ItemsController::class);
    /**
     * ============8================
     * vinyl API routes
     */
Route::apiResourcec('vinyls', ItemsController::class);
    /**
     * ============9================
     * dvd audios API routes
     */
Route::apiResourcec('dvdaudio', dvdaudioController::class);
});

