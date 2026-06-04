<?php

use App\Http\Controllers\HomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('api/validate-doctor', 'DoctorController@validateDoctor');
Route::get('/api/income-data', [HomeController::class, 'getIncomeData'])->name('api.income.data');
Route::get('/income', [HomeController::class, 'getcomeData'])->name('api.income');
use App\Http\Controllers\PrescriptionController;

Route::post('/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
