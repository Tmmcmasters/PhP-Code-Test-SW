<?php

use App\Http\Controllers\CommentReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CommentReportController::class, 'index']);
Route::post('/ship-dates', [CommentReportController::class, 'populateShipDates']);
