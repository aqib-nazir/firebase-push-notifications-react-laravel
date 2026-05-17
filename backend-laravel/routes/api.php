<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FcmController;

Route::post('/fcm/token', [FcmController::class, 'store']);
Route::post('/notifications/send', [FcmController::class, 'send']);
