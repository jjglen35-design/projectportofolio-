<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::post('/kontak', [PortfolioController::class, 'sendContact'])->name('portfolio.contact');
