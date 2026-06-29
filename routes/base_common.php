<?php

use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\CommunicationTemplateController;
use App\Http\Controllers\Backend\CustomerController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\EnquiryController;
use App\Http\Controllers\Backend\MenuItemController;
use App\Http\Controllers\Backend\PageController;
use App\Http\Controllers\Backend\PartyController;
use App\Http\Controllers\Backend\RoleController;
use Illuminate\Support\Facades\Route;

/*Base and backend Start here*/
Route::get('/admin-dashboard',[DashboardController::class,'index'])->name('admin-dashboard');
Route::get('/admin-customer',[CustomerController::class,'index'])->name('admin-customer');
Route::get('/admin-add-customer',[CustomerController::class,'add'])->name('admin-add-customer');
/*Base and backend End Here*/
/*Page start here*/
Route::get('/admin-pages',[PageController::class,'index'])->name('admin-pages');
Route::get('/admin-page-add',[PageController::class,'add'])->name('admin-page-add');
Route::post('/admin-page-store',[PageController::class,'store'])->name('admin-page-store');
Route::get('/admin-page-edit/{id}',[PageController::class,'edit'])->name('admin-page-edit');
Route::post('/admin-page-update/{id}',[PageController::class,'update'])->name('admin-page-update');
/*Page End here*/
/*Enquiry start here*/
Route::get('/admin-enquiry',[EnquiryController::class,'index'])->name('admin-enquiry');
Route::get('/admin-enquiry-add',[EnquiryController::class,'add'])->name('admin-enquiry-add');
Route::post('/admin-enquiry-store',[EnquiryController::class,'store'])->name('admin-enquiry-store');
Route::get('/admin-enquiry-edit/{id}',[EnquiryController::class,'edit'])->name('admin-enquiry-edit');
Route::post('/admin-enquiry-update/{id}',[EnquiryController::class,'update'])->name('admin-enquiry-update');
/*Enquiry End here*/
/*Blog start here*/
Route::get('/admin-blogs',[BlogController::class,'index'])->name('admin-blogs');
Route::get('/admin-add-blog',[BlogController::class,'add'])->name('admin-add-blog');
Route::post('/admin-blog/store',[BlogController::class,'store'])->name('admin-blog-store');
Route::get('/admin-edit-blog/{id}',[BlogController::class,'edit'])->name('admin-edit-blog');
Route::post('/admin-blog-update/{id}',[BlogController::class,'update'])->name('admin-blog-update');
/*Blog end here*/
/* Routes for Parties module Started */
Route::get('/parties', [PartyController::class, 'index'])->name('parties.index');
Route::get('/parties/create', [PartyController::class, 'create'])->name('parties.create');
Route::post('/parties', [PartyController::class, 'store'])->name('parties.store');
Route::get('/parties/{party}/edit', [PartyController::class, 'edit'])->name('parties.edit');
Route::post('/parties/{party}', [PartyController::class, 'update'])->name('parties.update');
Route::delete('/parties/{party}', [PartyController::class, 'destroy'])->name('parties.destroy');
/* Routes for Parties module ended */

/* Routes for CommunicationTemplate module Started */
Route::get('/CommunicationTemplate', [CommunicationTemplateController::class, 'index'])->name('templates.index');
Route::get('/CommunicationTemplate/create', [CommunicationTemplateController::class, 'create'])->name('templates.create');
Route::post('/CommunicationTemplate', [CommunicationTemplateController::class, 'store'])->name('templates.store');
Route::get('/CommunicationTemplate/{template}/edit', [CommunicationTemplateController::class, 'edit'])->name('templates.edit');
Route::put('/CommunicationTemplate/{template}', [CommunicationTemplateController::class, 'update'])->name('templates.update');
Route::delete('/CommunicationTemplate/{template}', [CommunicationTemplateController::class, 'destroy'])->name('templates.destroy');
/* Routes for CommunicationTemplate module ended */

/* Routes for Roles module Started */
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
/* Routes for Roles module ended */

/* Routes for MenuList  module Started */
Route::get('/menulists', [MenuItemController::class, 'index'])->name('menulists.index');
Route::get('/menulists/create', [MenuItemController::class, 'create'])->name('menulists.create');
Route::post('/menulists', [MenuItemController::class, 'store'])->name('menulists.store');
Route::get('/menulists/{menu}/edit', [MenuItemController::class, 'edit'])->name('menulists.edit');
Route::put('/menulists/{menu}', [MenuItemController::class, 'update'])->name('menulists.update');
Route::delete('/menulists/{menu}', [MenuItemController::class, 'destroy'])->name('menulists.destroy');
/* Routes for  MenuList module ended */
