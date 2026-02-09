<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\InviteController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\Admin\CoachController;
use App\Http\Controllers\Admin\ScoutController;
use App\Http\Controllers\MasterDataController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/scouts/signup', [AuthController::class, 'scoutSignup']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------------------------
    | SCM ADMIN (SYSTEM OWNERS)
    |--------------------------------------------------
    */
    Route::middleware('role:scm_admin')->group(function () {
        Route::get('/users/pending', [ApprovalController::class, 'pending']);
        Route::post('/users/{id}/approve', [ApprovalController::class, 'approve']);
        Route::post('/users/{id}/reject', [ApprovalController::class, 'reject']);
        Route::post('/invite', [InviteController::class, 'invite']);
        Route::post('/coaches/{id}/assign-team', [CoachController::class, 'assignTeam']);
        Route::get('/coaches/{id}', [CoachController::class, 'show']);
        Route::post('/coaches/{id}/remove-team', [CoachController::class, 'removeTeam']);
        Route::post('/scouts/{id}/remove', [ScoutController::class, 'remove']);
    });

    Route::middleware('role:scm_admin|coach')
        ->post('/players', [PlayerController::class, 'store']);

    Route::middleware('role:scm_admin|coach|scout')
        ->get('/players', [PlayerController::class, 'index']);
});


Route::get('countries/list', [MasterDataController::class, 'countries']);
Route::get('leagues/list', [MasterDataController::class, 'leagues']);
Route::get('clubs/list', [MasterDataController::class, 'clubs']);
