<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PhoneController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceUserController;
use App\Http\Controllers\PhoneUserController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login',[AuthController::class, "authenticate"])->name("users.login");
Route::post('/register',[RegisterController::class, "store"])->name("users.register");
Route::middleware('auth:sanctum')->post('/logout',[AuthController::class, "logout"])->name("users.logout");

Route::get('/phones', [PhoneController::class,"index"])->name("phones.index");
Route::get('/phones/{id}', [PhoneController::class,"show"])->name("phones.show")->whereNumber("id");
Route::middleware('auth:sanctum')->post('/phones', [PhoneController::class,"store"])->name("phones.store");
Route::middleware('auth:sanctum')->put('/phones/{id}', [PhoneController::class,"update"])->name("phones.update")->whereNumber("id");
Route::middleware('auth:sanctum')->delete('/phones/{id}', [PhoneController::class,"destroy"])->name("phones.destroy")->whereNumber("id");

Route::get('/services', [ServiceController::class,"index"])->name("services.index");
Route::get('/services/{id}', [ServiceController::class,"show"])->name("services.show")->whereNumber("id");
Route::middleware('auth:sanctum')->post('/services', [ServiceController::class,"store"])->name("services.store");
Route::middleware('auth:sanctum')->put('/services/{id}', [ServiceController::class,"update"])->name("services.update")->whereNumber("id");
Route::middleware('auth:sanctum')->delete('/services/{id}', [ServiceController::class,"destroy"])->name("services.destroy")->whereNumber("id");

Route::middleware('auth:sanctum')->get('/users', [UserController::class,"getUser"])->name("users.getUser");
Route::middleware('auth:sanctum')->put('/users/{id}', [UserController::class,"update"])->name("users.update")->whereNumber("id");

Route::post('/service_user', [ServiceUserController::class,"store"])->name("serviceuser.store");
Route::get('/service_user', [ServiceUserController::class,"index"])->name("serviceuser.index");

Route::post('/phone_user', [PhoneUserController::class,"store"])->name("phoneuser.store");
Route::get('/phone_user', [PhoneUserController::class,"index"])->name("phoneuser.index");