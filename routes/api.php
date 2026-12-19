<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ItemApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\TagApiController;

Route::get('/items', [ItemApiController::class, 'index']);
Route::get('/items/{item:slug}', [ItemApiController::class, 'show']);

Route::get('/categories', [CategoryApiController::class, 'index']);
Route::get('/tags', [TagApiController::class, 'index']);
