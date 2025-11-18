<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HarryPotterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HarryPotterController::class, 'index'])->name('harry-potter.index');
Route::get('/character/{id}', [HarryPotterController::class, 'show'])->name('harry-potter.show');