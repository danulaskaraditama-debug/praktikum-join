<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Response;

Route::get('/inner', [PeminjamanController::class, 'apiInner']);
Route::get('/left', [PeminjamanController::class, 'apiLeft']);
Route::get('/right', [PeminjamanController::class, 'apiRight']);
Route::get('/aktif', [PeminjamanController::class, 'apiAktif']);
Route::get('/jumlah', [PeminjamanController::class, 'apiJumlah']);
