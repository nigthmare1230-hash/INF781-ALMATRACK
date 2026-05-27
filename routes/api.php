<?php


use App\Http\Controllers\Api\ApiProductController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth:sanctum', 'permission:ver productos'])->group(function () {
    Route::get('/products', [ApiProductController::class, 'index']);
});

Route::middleware(['auth:sanctum', 'permission:confirmar entrega'])->group(function () {
    Route::post('/deliveries/{id}/confirm', [ApiProductController::class, 'confirmarEntrega']);
});

Route::middleware(['auth:sanctum', 'permission:crear productos'])->group(function () {
    Route::post('/products', [ApiProductController::class, 'intentarCrear']);
});
