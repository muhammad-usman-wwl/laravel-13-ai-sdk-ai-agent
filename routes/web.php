<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DraftController;


Route::get('/', [DraftController::class, 'index']);
Route::post('/drafts', [DraftController::class, 'store']);
