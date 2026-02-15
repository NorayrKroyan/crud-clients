<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\ContactsLookupController;

Route::get('/clients', [ClientController::class, 'index']);
Route::post('/clients', [ClientController::class, 'store']);
Route::put('/clients/{id}', [ClientController::class, 'update']);
Route::delete('/clients/{id}', [ClientController::class, 'destroy']);
Route::post('/clients/{id}/restore', [ClientController::class, 'restore']);

// ✅ this must match your file/class name
Route::get('/lookups/contacts', [ContactsLookupController::class, 'contacts']);
