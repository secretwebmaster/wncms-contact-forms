<?php

namespace Secretwebmaster\WncmsContactForms\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Secretwebmaster\WncmsContactForms\Models\ContactFormSubmission;

class ContactFormSubmissionNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected ContactFormSubmission $submission;

    /**
     * Create a new job instance.
     */
    public function __construct(ContactFormSubmission $submission)
    {
        $this->submission = $submission;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Temporary fake implementation
        Log::info('[ContactFormSubmissionNotification] New submission received', [
            'id' => $this->submission->id,
            'contact_form_id' => $this->submission->contact_form_id,
            'website_id' => $this->submission->website_id,
            'content' => $this->submission->content,
        ]);
    }
}
