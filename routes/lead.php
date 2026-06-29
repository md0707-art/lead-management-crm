<?php

use App\Http\Controllers\Backend\LeadController;
use App\Http\Controllers\Backend\LeadSourceController;
use App\Http\Controllers\Backend\LeadStatusController;
use App\Http\Controllers\Backend\LeadActivityController;
use App\Http\Controllers\Backend\LeadAssignmentController;
use App\Http\Controllers\Backend\LeadContactController;
use App\Http\Controllers\Backend\LeadNoteController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth.session')->group(function () {
    // Lead Routes
    Route::resource('leads', LeadController::class);
    
    // Lead Source Routes
    Route::resource('lead-sources', LeadSourceController::class);
    
    // Lead Status Routes
    Route::resource('lead-statuses', LeadStatusController::class);
    
    // Lead Activity Routes
    Route::get('lead-activities/lead/{leadId}', [LeadActivityController::class, 'byLead'])->name('lead-activities.by-lead');
    Route::get('lead-activities/upcoming-followups', [LeadActivityController::class, 'upcomingFollowups'])->name('lead-activities.upcoming-followups');
    Route::resource('lead-activities', LeadActivityController::class);
    
    // Lead Assignment Routes
    Route::get('lead-assignments/lead/{leadId}', [LeadAssignmentController::class, 'byLead'])->name('lead-assignments.by-lead');
    Route::get('lead-assignments/user/{userId}', [LeadAssignmentController::class, 'byUser'])->name('lead-assignments.by-user');
    Route::resource('lead-assignments', LeadAssignmentController::class);
    
    // Lead Contact Routes
    Route::get('lead-contacts/lead/{leadId}', [LeadContactController::class, 'byLead'])->name('lead-contacts.by-lead');
    Route::resource('lead-contacts', LeadContactController::class);
    
    // Lead Note Routes
    Route::get('lead-notes/lead/{leadId}', [LeadNoteController::class, 'byLead'])->name('lead-notes.by-lead');
    Route::resource('lead-notes', LeadNoteController::class);
    
    // Additional Lead Routes
    Route::get('leads/{id}/convert', [LeadController::class, 'convert'])->name('leads.convert');


    Route::get('/leads/check-contact', [LeadController::class, 'checkContact'])->name('leads.check-contact');
});