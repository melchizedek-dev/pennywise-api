<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseTypeController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\IncomeTypeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::prefix("auth")->group(function () {
        Route::post("/signup", [AuthController::class, "signup"])->name("auth.signup");
        Route::post("/login", [AuthController::class, "login"])->name("auth.login");
    });

    Route::prefix('finance')->middleware("auth:sanctum")->group(function () {
        Route::apiResource("expense", ExpenseController::class);
        Route::apiResource("expense-type", ExpenseTypeController::class);

        Route::apiResource("income", IncomeController::class);
        Route::apiResource("income-type", IncomeTypeController::class);
    });
});

