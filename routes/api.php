<?php

use App\Http\Controllers\Api\V1\ClientController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\PolicyController;
use App\Http\Controllers\Api\V1\QuoteController;
use App\Http\Controllers\Api\V1\VehicleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Clients
    Route::post('clients', [ClientController::class, 'store']);
    Route::get('clients/{public_id}', [ClientController::class, 'show']);
    Route::put('clients/{public_id}', [ClientController::class, 'update']);
    Route::delete('clients/{public_id}', [ClientController::class, 'destroy']);

    // Vehicles
    Route::post('clients/{public_id}/vehicles', [VehicleController::class, 'store']);
    Route::get('vehicles/{public_id}', [VehicleController::class, 'show']);
    Route::put('vehicles/{public_id}', [VehicleController::class, 'update']);
    Route::delete('vehicles/{public_id}', [VehicleController::class, 'destroy']);

    // Quotes
    Route::post('quotes', [QuoteController::class, 'store']);
    Route::get('quotes/offer/{offer_code}', [QuoteController::class, 'showByOfferCode']);

    // Payments
    Route::post('payments', [PaymentController::class, 'store']);

    // Policies
    Route::get('policies/{public_id}', [PolicyController::class, 'show']);
});

Route::get('quotes/{public_id}/pdf', [QuoteController::class, 'downloadPdf'])->name('api.quotes.pdf');
Route::get('policies/{public_id}/pdf', [PolicyController::class, 'downloadPdf'])->name('api.policies.pdf');
