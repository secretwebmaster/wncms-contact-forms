<?php

use Illuminate\Support\Facades\Route;
use Secretwebmaster\WncmsContactForms\Http\Controllers\Frontend\ContactFormSubmissionController;
use Secretwebmaster\WncmsContactForms\Http\Controllers\Frontend\ContactFormCaptchaController;

Route::prefix('contact-form')
    ->middleware(['web', 'is_installed', 'has_website'])
    ->group(function () {

        Route::post('/submit-ajax', [ContactFormSubmissionController::class, 'submit_ajax'])->name('frontend.contact_forms.submit_ajax');

        Route::get('/captcha', [ContactFormCaptchaController::class, 'image'])->name('frontend.contact_forms.captcha');
    });
