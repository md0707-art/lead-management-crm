<?php


use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/home', [FrontendController::class, 'index'])->name('home');
Route::get('/about-us', [FrontendController::class, 'aboutUs'])->name('aboutUs');
Route::get('/contact-us', [FrontendController::class, 'contactUs'])->name('contactUs');
