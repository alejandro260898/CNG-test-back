<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/clients', [ClientController::class, 'index']);

Route::get('/proveedores', [ProveedorController::class, 'index']);
Route::post('/proveedores', [ProveedorController::class, 'store']);
Route::put('/proveedores/{id}', [ProveedorController::class, 'update']);
Route::patch('/proveedores/{id}', [ProveedorController::class, 'update']);
Route::get('/proveedores/{id}/productos', [ProveedorController::class, 'productos']);
Route::get('/proveedores/{id}', [ProveedorController::class, 'show']);
Route::delete('/proveedores/{id}', [ProveedorController::class, 'destroy']);

Route::get('/productos', [ProductoController::class, 'index']);
Route::post('/productos', [ProductoController::class, 'store']);
Route::put('/productos/{sku}', [ProductoController::class, 'update']);
Route::patch('/productos/{sku}', [ProductoController::class, 'update']);
Route::get('/productos/{sku}', [ProductoController::class, 'show']);
Route::delete('/productos/{sku}', [ProductoController::class, 'destroy']);