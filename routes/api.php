<?php

use App\Http\Controllers\Resources\MarketController;
use Illuminate\Support\Facades\Route;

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

Route::group(['prefix' => 'v1'], function () {
    Route::get('search/markets', [MarketController::class, 'search'])->name('market.search');
    Route::get('housing-event-prices/{parcl_id}', [MarketController::class, 'housingEventPrices'])->name('market.housingEventPrices');
    Route::get('housing-event-counts/{parcl_id}', [MarketController::class, 'housingEventCounts'])->name('market.housingEventCounts');
});