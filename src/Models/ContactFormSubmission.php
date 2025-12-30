<?php

namespace Secretwebmaster\WncmsContactForms\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Wncms\Models\BaseModel;

class ContactFormSubmission extends BaseModel
{
    use HasFactory;

    public static $packageId = 'wncms-contact-forms';

    public static $modelKey = 'contact_form_submission';

    protected $guarded = [];
    
    protected $casts = [
        'content' => 'array'
    ];

    public const ICONS = [
        'fontawesome' => 'fa-solid fa-envelope-open-text'
    ];

    public const ORDERS = [
        'created_at',
        'status',
    ];

    public const ROUTES = [
        // 'index',
    ];

    public const STATUSES = [
        'read',
        'unread',
        'replied',
    ];

    public function contact_form()
    {
        return $this->belongsTo(wncms()->getModelClass('contact_form'));
    }
}
