<?php

use App\Http\Controllers\BalanceController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('1');
});

// зачисление денег на счет
Route::post('/deposit', [BalanceController::class, 'deposit'])->name('deposit');


// снятие денег со счета
Route::post('/withdraw', [BalanceController::class, 'withdraw'])->name('withdraw');

// перевод денег между пользователями
Route::post('/transfer', [BalanceController::class, 'transfer'])->name('transfer');

// возврат баланса денег
Route::get('/balance', [BalanceController::class, 'getBalance'])->name('balance');
