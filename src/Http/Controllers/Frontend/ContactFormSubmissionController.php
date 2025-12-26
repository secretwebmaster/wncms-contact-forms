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
        if (!$contactFormId) {
            return response()->json([
                'status'  => 'fail',
                'message' => __('wncms::word.invalid_request'),
            ]);
        }

        // Load contact form with options
        $contactForm = wncms()->getModelClass('contact_form')::find($contactFormId);
        if (!$contactForm) {
            return response()->json([
                'status'  => 'fail',
                'message' => __('wncms::word.model_not_found'),
            ]);
        }

        // Server-side validation
        foreach ($contactForm->options as $option) {

            $name = $option->name;
            $type = $option->type;
            $isRequired = (bool) ($option->pivot->is_required ?? false);

            // Skip non-user-input types
            if (in_array($type, ['hidden', 'utm_trackers'])) {
                continue;
            }

            // required check
            if ($isRequired) {

                // checkbox / radio
                if (in_array($type, ['checkbox', 'radio'])) {
                    if (empty($formData[$name])) {
                        return response()->json([
                            'status'  => 'fail',
                            'message' => __('wncms::word.field_is_required', ['field_name' => $option->display_name]),
                        ]);
                    }
                }
                // normal input
                else {
                    if (!isset($formData[$name]) || trim((string) $formData[$name]) === '') {
                        return response()->json([
                            'status'  => 'fail',
                            'message' => __('wncms::word.field_is_required', ['field_name' => $option->display_name]),
                            'test' =>$name ?? 'not set',
                        ]);
                    }
                }
            }

            // captcha
            if ($type === 'captcha') {

                $expected = session('wncms_contact_form_captcha');
                $input = strtoupper(trim($formData[$name] ?? ''));

                if (!$expected || $input !== strtoupper($expected)) {
                    return response()->json([
                        'status'  => 'fail',
                        'message' => __('wncms-contact-forms::word.captcha_invalid'),
                    ]);
                }

                // one-time captcha
                session()->forget('wncms_contact_form_captcha');

                unset($formData[$name]);
            }
        }

        // Create submission record
        $submission = $this->modelClass::create([
            'contact_form_id' => $contactFormId,
            'content'         => $formData,
        ]);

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
