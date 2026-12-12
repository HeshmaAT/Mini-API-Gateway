<?php

use App\Http\Controllers\GatewayController;
use Illuminate\Support\Facades\Route;

Route::any('/{service}/{path?}', GatewayController::class)
    ->where('path', '.*')
    ->name('gateway.forward');
