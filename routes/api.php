<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CallbackController;

use App\Http\Controllers\PaymentController;

Route::post('/payments',[PaymentController::class,'store']);

Route::get('/merchant/{id}/balance',[PaymentController::class,'balance']);

Route::post('/callbacks/call',[CallbackController::class,'Callback']);