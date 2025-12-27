<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParkingController;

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
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/dashboard', [ParkingController::class, 'index'])->middleware(['auth'])->name('dashboard');

// Araç giriş işlemi
Route::post('/parking/check-in', [ParkingController::class, 'checkIn'])->middleware(['auth'])->name('parking.check-in');
Route::post('/parking/check-out/{id}', [ParkingController::class, 'checkOut'])->name('parking.check-out');
Route::get('/parking/receipt/{id}', [ParkingController::class, 'downloadReceipt'])->name('parking.receipt');
Route::post('/parking/check-out-qr/{id}', [ParkingController::class, 'checkOutByQR'])->name('parking.check-out-qr');

require __DIR__.'/auth.php';
