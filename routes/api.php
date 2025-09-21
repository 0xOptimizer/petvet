<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AIController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ScheduleTimetableController;
use App\Http\Controllers\PetController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {
    // UserController
    Route::apiResource('users', UserController::class);

    Route::get('/leaderboard/chart', [LeaderboardController::class, 'chartData'])->name('api.leaderboard.chart');
    Route::get('/leaderboard/highest', [LeaderboardController::class, 'highestMember'])->name('api.leaderboard.highest');
    Route::get('/leaderboard/latest', [LeaderboardController::class, 'latestSales'])->name('api.leaderboard.latest');
    Route::get('/leaderboard/history', [LeaderboardController::class, 'salesHistory'])->name('api.leaderboard.salesHistory');
    Route::apiResource('leaderboard', LeaderboardController::class)->names([
        'index' => 'api.leaderboard.index',
        'store' => 'api.leaderboard.store',
        'show' => 'api.leaderboard.show',
        'update' => 'api.leaderboard.update',
        'destroy' => 'api.leaderboard.destroy'
    ]);

    // Schedule CRUD
    Route::get('/schedules', [ScheduleController::class, 'index']);
    Route::get('/schedules/{uuid}', [ScheduleController::class, 'show']);
    Route::post('/schedules', [ScheduleController::class, 'store']);
    Route::put('/schedules/{uuid}', [ScheduleController::class, 'update']);
    Route::delete('/schedules/{uuid}', [ScheduleController::class, 'destroy']);

    // Schedule queries
    Route::get('/schedules/user/{userUuid}', [ScheduleController::class, 'getUserSchedules']);
    Route::get('/schedules/vet/{vetUuid}', [ScheduleController::class, 'getVetSchedules']);
    Route::get('/schedules/availability/{vetUuid}/{date}/{time}', [ScheduleController::class, 'checkAvailability']);
    Route::get('/schedules/slots/{vetUuid}/{date}', [ScheduleController::class, 'getAvailableSlots']);

    // Timetable CRUD
    Route::get('/timetables', [ScheduleTimetableController::class, 'index']);
    Route::get('/timetables/{uuid}', [ScheduleTimetableController::class, 'show']);
    Route::post('/timetables', [ScheduleTimetableController::class, 'store']);
    Route::put('/timetables/{uuid}', [ScheduleTimetableController::class, 'update']);
    Route::delete('/timetables/{uuid}', [ScheduleTimetableController::class, 'destroy']);

    // Pets CRUD
    Route::get('/pets', [PetController::class, 'index']);
    Route::get('/pets/{uuid}', [PetController::class, 'show']);
    Route::post('/pets', [PetController::class, 'store']);
    Route::put('/pets/{uuid}', [PetController::class, 'update']);
    Route::delete('/pets/{uuid}', [PetController::class, 'destroy']);

    // Pet queries
    Route::get('/pets/user/{userUuid}', [PetController::class, 'getUserPets']);
    Route::get('/pets/vet/{vetUuid}', [PetController::class, 'getVetPets']);

	Route::get('/vets/closest', [UserController::class, 'findClosestVets']);

    // Marketplace Routes
    Route::get('marketplace/statistics', [MarketplaceController::class, 'statistics']);
    Route::get('marketplace/my-listings', [MarketplaceController::class, 'getUserListings']);
    Route::apiResource('marketplace', MarketplaceController::class);

    Route::get('/ai/summary/request', [AIController::class, 'getChatResponse'])->name('api.ai.summary.request');
});