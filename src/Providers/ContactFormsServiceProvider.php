<?php

namespace Secretwebmaster\WncmsContactForms\Providers;

use Illuminate\Support\ServiceProvider;
use Secretwebmaster\WncmsContactForms\Database\Seeders\ContactFormSeeder;
use Secretwebmaster\WncmsContactForms\Models\ContactForm;
use Secretwebmaster\WncmsContactForms\Models\ContactFormOption;
use Secretwebmaster\WncmsContactForms\Models\ContactFormSubmission;
use Secretwebmaster\WncmsContactForms\Services\Managers\ContactFormManager;
use Secretwebmaster\WncmsContactForms\Http\Controllers\Backend\ContactFormController;
use Secretwebmaster\WncmsContactForms\Http\Controllers\Backend\ContactFormOptionController;
use Secretwebmaster\WncmsContactForms\Http\Controllers\Backend\ContactFormSubmissionController;
use Secretwebmaster\WncmsContactForms\Http\Controllers\Frontend\ContactFormSubmissionController as FrontendSubmissionController;

class ContactFormsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register manager singleton (frontend cache optimization)
        $this->app->singleton('wncms.contact_form', fn() => new ContactFormManager());
    }

    public function boot(): void
    {
        $basePath = __DIR__ . '/../../';
        // Load resources
        $this->loadMigrationsFrom($basePath . 'database/migrations');
        $this->loadViewsFrom($basePath . 'resources/views', 'wncms-contact-forms');
        $this->loadTranslationsFrom($basePath . 'lang', 'wncms-contact-forms');
        // Load all available route files
        foreach (['web', 'api'] as $file) {
            $path = __DIR__ . "/../../routes/{$file}.php";
            if (file_exists($path)) {
                $this->loadRoutesFrom($path);
            }
        }

        // Register this package into WNCMS core
        wncms()->registerPackage('wncms-contact-forms', [
            'base' => $basePath,

            'info' => [
                'name' => [
                    'en'    => 'Contact Forms',
                    'zh_TW' => '聯絡表單',
                    'zh_CN' => '联系表单',
                    'ja'    => 'お問い合わせフォーム',
                ],
                'description' => [
                    'en'    => 'Manage contact forms, custom fields, and submissions.',
                    'zh_TW' => '管理聯絡表單、欄位與提交內容。',
                    'zh_CN' => '管理联系表单、字段和提交内容。',
                    'ja'    => 'お問い合わせフォームと送信内容を管理します。',
                ],
                'version' => '1.0.0',
                'author'  => 'Secretwebmaster',
                'icon'    => 'fa-regular fa-envelope',
            ],

            'models' => [
                'contact_form'           => ContactForm::class,
                'contact_form_option'    => ContactFormOption::class,
                'contact_form_submission' => ContactFormSubmission::class,
            ],

            'managers' => [
                'contact_form' => ContactFormManager::class,
            ],

            'controllers' => [
                'contact_form'           => ContactFormController::class,
                'contact_form_option'    => ContactFormOptionController::class,
                'contact_form_submission' => ContactFormSubmissionController::class,
                'frontend_submission'    => FrontendSubmissionController::class,
            ],
            
            'seeders' => [
                ContactFormSeeder::class,
            ],

            // Backend menus
            'menus' => [
                [
                    'title' => [
                        'en'    => 'Contact Forms',
                        'zh_TW' => '聯絡表單',
                        'zh_CN' => '联系表单',
                        'ja'    => 'お問い合わせフォーム',
                    ],
                    'icon'        => 'fa-regular fa-envelope',
                    'permission'  => 'contact_form_index',
                    'items' => [
                        [
                            'name'        => [
                                'en'    => 'Form List',
                                'zh_TW' => '表單列表',
                                'zh_CN' => '表单列表',
                                'ja'    => 'フォーム一覧',
                            ],
                            'route'       => 'contact_forms.index',
                            'permission'  => 'contact_form_index',
                        ],
                        [
                            'name'        => [
                                'en'    => 'Create Form',
                                'zh_TW' => '新增表單',
                                'zh_CN' => '新增表单',
                                'ja'    => 'フォームを作成',
                            ],
                            'route'       => 'contact_forms.create',
                            'permission'  => 'contact_form_create',
                        ],
                    ],
                ],

                [
                    'title' => [
                        'en'    => 'Form Options',
                        'zh_TW' => '表單欄位',
                        'zh_CN' => '表单字段',
                        'ja'    => 'フォーム項目',
                    ],
                    'icon'        => 'fa-solid fa-list',
                    'permission'  => 'contact_form_option_index',
                    'items' => [
                        [
                            'name'        => [
                                'en'    => 'Option List',
                                'zh_TW' => '欄位列表',
                                'zh_CN' => '字段列表',
                                'ja'    => '項目一覧',
                            ],
                            'route'       => 'contact_form_options.index',
                            'permission'  => 'contact_form_option_index',
                        ],
                    ],
                ],

                [
                    'title' => [
                        'en'    => 'Submissions',
                        'zh_TW' => '表單提交',
                        'zh_CN' => '表单提交',
                        'ja'    => '送信データ',
                    ],
                    'icon'        => 'fa-solid fa-inbox',
                    'permission'  => 'contact_form_submission_index',
                    'items' => [
                        [
                            'name'        => [
                                'en'    => 'Submission List',
                                'zh_TW' => '提交列表',
                                'zh_CN' => '提交列表',
                                'ja'    => '送信一覧',
                            ],
                            'route'       => 'contact_form_submissions.index',
                            'permission'  => 'contact_form_submission_index',
                        ],
                    ],
                ],
            ],

            // Auto-register permissions
            'permissions' => [
                // Contact Forms
                'contact_form_index',
                'contact_form_create',
                'contact_form_clone',
                'contact_form_show',
                'contact_form_edit',
                'contact_form_delete',
                'contact_form_bulk_delete',

                // Contact Form Options
                'contact_form_option_index',
                'contact_form_option_create',
                'contact_form_option_clone',
                'contact_form_option_show',
                'contact_form_option_edit',
                'contact_form_option_delete',
                'contact_form_option_bulk_delete',

                // Contact Form Submissions
                'contact_form_submission_index',
                'contact_form_submission_show',
                'contact_form_submission_edit',
                'contact_form_submission_delete',
                'contact_form_submission_bulk_delete',
                'contact_form_submission_export',
            ],

        ]);
    }
}
