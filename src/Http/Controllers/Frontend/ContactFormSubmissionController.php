<?php

namespace Secretwebmaster\WncmsContactForms\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Wncms\Http\Controllers\Frontend\FrontendController;
use Secretwebmaster\WncmsContactForms\Models\ContactFormSubmission;
use Secretwebmaster\WncmsContactForms\Jobs\ContactFormSubmissionNotification;

class ContactFormSubmissionController extends FrontendController
{
    protected string $modelClass = ContactFormSubmission::class;
    protected array $cacheTags = ['contact_form_submissions'];
    protected string $singular = 'contact_form_submission';
    protected string $plural = 'contact_form_submissions';

    /**
     * Handle AJAX contact form submission.
     */
    public function submit_ajax(Request $request)
    {
        info($request->all());
        // Convert serialized form data to array
        parse_str($request->formData, $formData);

        info($formData);

        $contactFormId = $formData['contact_form_id'] ?? null;
        unset($formData['_token'], $formData['contact_form_id']);

        info($formData);
        info($contactFormId);

        // Create submission record
        $submission = $this->modelClass::create([
            'contact_form_id' => $contactFormId,
            'content'         => $formData,
        ]);

        info($submission);

        // Dispatch email notification if SMTP is enabled
        if (gss('enable_smtp') && gss('superadmin_email')) {
            ContactFormSubmissionNotification::dispatch($submission);
        }

        return response()->json([
            'status'      => 'success',
            'message'     => __('wncms::word.successfully_submitted'),
            'btn_text'    => __('wncms::word.submitted'),
            'restoreBtn'  => false,
        ]);
    }
}
