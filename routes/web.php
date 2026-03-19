<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/proyectos', [PortfolioController::class, 'projects'])->name('projects');
Route::get('/habilidades', [PortfolioController::class, 'skills'])->name('skills');
Route::get('/contacto', [PortfolioController::class, 'contact'])->name('contact');
