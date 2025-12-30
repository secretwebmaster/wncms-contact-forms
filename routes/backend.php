<?php

use Illuminate\Support\Facades\Route;
use Secretwebmaster\WncmsContactForms\Http\Controllers\Backend\ContactFormController;
use Secretwebmaster\WncmsContactForms\Http\Controllers\Backend\ContactFormOptionController;
use Secretwebmaster\WncmsContactForms\Http\Controllers\Backend\ContactFormSubmissionController;

Route::prefix('panel')
    ->middleware(['web', 'auth', 'is_installed', 'has_website'])
    ->group(function () {

        // Contact Forms
        Route::prefix('contact-forms')->controller(ContactFormController::class)->group(function () {
            Route::get('/', 'index')->name('contact_forms.index')->middleware('can:contact_form_index');
            Route::get('/create', 'create')->name('contact_forms.create')->middleware('can:contact_form_create');
            Route::get('/create/{id}', 'create')->name('contact_forms.clone')->middleware('can:contact_form_create');
            Route::post('/', 'store')->name('contact_forms.store')->middleware('can:contact_form_create');
            Route::get('/{id}/edit', 'edit')->name('contact_forms.edit')->middleware('can:contact_form_edit');
            Route::patch('/{id}', 'update')->name('contact_forms.update')->middleware('can:contact_form_edit');
            Route::delete('/{id}', 'destroy')->name('contact_forms.destroy')->middleware('can:contact_form_delete');
            Route::post('/bulk_delete', 'bulk_delete')->name('contact_forms.bulk_delete')->middleware('can:contact_form_bulk_delete');
        });

        // Contact Form Options
        Route::prefix('contact-form-options')->controller(ContactFormOptionController::class)->group(function () {
            Route::get('/', 'index')->name('contact_form_options.index')->middleware('can:contact_form_option_index');
            Route::get('/create', 'create')->name('contact_form_options.create')->middleware('can:contact_form_option_create');
            Route::get('/create/{id}', 'create')->name('contact_form_options.clone')->middleware('can:contact_form_option_create');
            Route::post('/', 'store')->name('contact_form_options.store')->middleware('can:contact_form_option_create');
            Route::get('/{id}/edit', 'edit')->name('contact_form_options.edit')->middleware('can:contact_form_option_edit');
            Route::patch('/{id}', 'update')->name('contact_form_options.update')->middleware('can:contact_form_option_edit');
            Route::delete('/{id}', 'destroy')->name('contact_form_options.destroy')->middleware('can:contact_form_option_delete');
            Route::post('/bulk_delete', 'bulk_delete')->name('contact_form_options.bulk_delete')->middleware('can:contact_form_option_bulk_delete');
        });

        // Contact Form Submissions
        Route::prefix('contact-form-submissions')->controller(ContactFormSubmissionController::class)->group(function () {
            Route::get('/', 'index')->name('contact_form_submissions.index')->middleware('can:contact_form_submission_index');
            Route::get('/{id}/edit', 'edit')->name('contact_form_submissions.edit')->middleware('can:contact_form_submission_edit');
            Route::patch('/{id}', 'update')->name('contact_form_submissions.update')->middleware('can:contact_form_submission_edit');
            Route::get('/{id}/show', 'show')->name('contact_form_submissions.show')->middleware('can:contact_form_submission_index');
            Route::get('/export/{type}', 'export')->name('contact_form_submissions.export')->middleware('can:contact_form_submission_index');
            Route::delete('/{id}', 'destroy')->name('contact_form_submissions.destroy')->middleware('can:contact_form_submission_delete');
            Route::post('/bulk_delete', 'bulk_delete')->name('contact_form_submissions.bulk_delete')->middleware('can:contact_form_submission_bulk_delete');
        });
    });
