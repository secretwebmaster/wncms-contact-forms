<?php

namespace Secretwebmaster\WncmsContactForms\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Wncms\Models\BaseModel;
use Wncms\Translatable\Traits\HasTranslations;

class ContactFormOption extends BaseModel
{
    use HasFactory;
    use HasTranslations;

    public static $packageId = 'wncms-contact-forms';

    public static $modelKey = 'contact_form_option';

    protected $guarded = [];

    public const ICONS = [
        'fontawesome' => 'fa-solid fa-square-envelope'
    ];

    public const ROUTES = [
        // 'index',
        // 'create',
    ];

    public const TYPES = [
        'text',
        'textarea',
        'number',
        'select',
        'radio',
        'checkbox',
        'hidden',
        'utm_trackers',

        'country',
        'city',
        'language',

        'captcha',
    ];

    protected $translatable = ['display_name', 'placeholder', 'default_value', 'options'];

    public function contact_form()
    {
        return $this->belongsToMany(wncms()->getModelClass('contact_form'), 'contact_form_option_relationship', 'option_id', 'form_id');
    }

    public function contact_forms()
    {
        return $this->belongsToMany(
            wncms()->getModelClass('contact_form'),
            'contact_form_option_relationship',
            'option_id',
            'form_id'
        );
    }
}
