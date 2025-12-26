<?php

namespace Secretwebmaster\WncmsContactForms\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Wncms\Models\BaseModel;
use Wncms\Translatable\Traits\HasTranslations;

class ContactForm extends BaseModel
{
    use HasFactory;
    use HasTranslations;

    public static $packageId = 'wncms-contact-forms';

    public static $modelKey = 'contact_form';

    protected $guarded = [];

    protected $translatable = ['title', 'description'];

    public function options()
    {
        return $this->belongsToMany(wncms()->getModelClass('contact_form_option'), 'contact_form_option_relationship', 'form_id', 'option_id')->withPivot('order', 'is_required');
    }

    public function getOptionDisplayName($fieldName)
    {
        $systemKeys = [
            'current_url',
        ];

        if (in_array($fieldName, $systemKeys)) {
            return __('wncms::word.' . $fieldName);
        }
        
        return $this->options->where('name', $fieldName)->first()?->display_name ?? $fieldName;
    }
}
