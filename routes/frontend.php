<?php

use Illuminate\Support\Facades\Route;
use Secretwebmaster\WncmsContactForms\Http\Controllers\Frontend\ContactFormSubmissionController;

Route::prefix('contact-form')
    ->middleware(['web', 'is_installed', 'has_website'])
    ->controller(ContactFormSubmissionController::class)
    ->group(function () {
        Route::post('/submit-ajax', 'submit_ajax')->name('frontend.contact_forms.submit_ajax');
    });
