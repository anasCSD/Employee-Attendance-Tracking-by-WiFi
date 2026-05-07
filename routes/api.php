


<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\EmployeeController;
use App\Http\Controllers\API\DeviceController;

Route::post('/employees', [EmployeeController::class, 'store']);
Route::post('/devices', [DeviceController::class, 'store']);