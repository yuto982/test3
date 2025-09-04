<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeightController;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/register/step1', [WeightController::class, 'showStep1']);
Route::post('/register/step2', [WeightController::class, 'registerStep1']);
Route::post('/weight_logs/create', [WeightController::class, 'registerStep2']);

Route::middleware('auth')->group(function () {
Route::post('/weight_logs', [WeightController::class, 'admin']);
Route::get('/weight_logs/search', [WeightController::class, 'search']);
Route::get('/weight_logs/{:weightLogId}', [WeightController::class, 'show']);
Route::post('/weight_logs/{:weightLogId}/update', [WeightController::class, 'update']);
Route::delete('/weight_logs/{:weightLogId}/delete', [WeightLogController::class, 'destroy']);Route::post('/wight_logs/goal_setting', [ProductController::class, 'store']);
});