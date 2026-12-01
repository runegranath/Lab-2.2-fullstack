<?php

use App\Http\Controllers\DiscgolfController;
use Illuminate\Support\Facades\Route;

// Skapar automatiskt alla CRUD-routes under /api/discs
Route::apiResource('discs', DiscgolfController::class);
