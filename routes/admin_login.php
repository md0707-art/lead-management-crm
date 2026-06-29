<?php
use App\Http\Controllers\Backend\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/',[LoginController::class,'adminLogin'])->name('admin-login');
// Routes for login
Route::post('/login-checked', [LoginController::class, 'login'])->name('login.attempt');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
