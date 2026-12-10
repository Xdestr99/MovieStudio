<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Sito pubblico. Il pannello di gestione è su /admin (Filament).
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/programmazione', [SiteController::class, 'schedule'])->name('schedule');
Route::get('/film/{event:slug}', [SiteController::class, 'film'])->name('film.show');
Route::get('/info', [SiteController::class, 'info'])->name('info');
