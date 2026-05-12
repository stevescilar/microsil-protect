<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SupportController;

Route::get('/', [PageController::class, 'home']);
Route::get('/services', [PageController::class, 'services']);
Route::get('/portfolio', [PageController::class, 'portfolio']);
Route::get('/contact', [PageController::class, 'contact']);

Route::get('/quote', [QuoteController::class, 'create']);
Route::post('/quote', [QuoteController::class, 'store']);

Route::get('/support', [SupportController::class, 'create']);
Route::post('/support', [SupportController::class, 'store']);