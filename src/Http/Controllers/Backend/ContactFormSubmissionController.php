<?php

namespace Secretwebmaster\WncmsContactForms\Http\Controllers\Backend;

use Illuminate\Http\Request;
use Wncms\Http\Controllers\Backend\BackendController;
use Maatwebsite\Excel\Facades\Excel;
use Secretwebmaster\WncmsContactForms\Exports\ContactFormSubmissionExport;
use Secretwebmaster\WncmsContactForms\Jobs\ContactFormSubmissionNotification;
use Secretwebmaster\WncmsContactForms\Models\ContactFormOption;

class ContactFormSubmissionController extends BackendController
{
    protected string $modelClass = \Secretwebmaster\WncmsContactForms\Models\ContactFormSubmission::class;
    protected array $cacheTags = ['contact_form_submissions'];
    protected string $singular = 'contact_form_submission';
    protected string $plural = 'contact_form_submissions';

    /**
     * Display paginated list of submissions.
     */
    public function index(Request $request)
    {
        $q = $this->modelClass::query();

        if ($request->keyword) {
            $q->where(function ($subq) use ($request) {
                $keywords = explode(",", $request->keyword);
                foreach ($keywords as $keyword) {
                    if (strpos($keyword, '=') !== false) {
                        [$key, $value] = explode('=', $keyword, 2);
                        $subq->orWhere("content->{$key}", 'like', "%{$value}%");
                        if (in_array($key, ['id', 'contact_form_id'])) {
                            $subq->orWhere($key, $value);
                        }
                    } else {
                        $subq->orWhere('content', 'like', "%{$keyword}%");
                    }
                }
            });
        }

        if ($request->order && in_array($request->order, $this->modelClass::ORDERS ?? [])) {
            $q->orderBy($request->order, $request->sort === 'asc' ? 'asc' : 'desc');
        }

        $q->orderBy('id', 'desc');

        $submissions = $q->paginate($request->page_size ?? 20);

        // Collect all keys appearing in the JSON content
        $allKeys = collect();

        foreach ($submissions as $submission) {
            $allKeys = $allKeys->merge(array_keys($submission->content ?? []));
        }

        $allKeys = $allKeys->unique()->toArray();

        $allKeysWithNames = ContactFormOption::whereIn('name', $allKeys)
            ->get()
            ->mapWithKeys(function ($option) {
                return [
                    $option->name => $option->display_name,
                ];
            })
            ->sortBy(fn($displayName) => $displayName);

        return $this->view('wncms-contact-forms::backend.contact_form_submissions.index', [
            'page_title' => wncms_model_word('contact_form_submission', 'management'),
            'contact_form_submissions' => $submissions,
            'allKeysWithNames' => $allKeysWithNames,
            'orders'  => $this->modelClass::ORDERS ?? ['id', 'created_at'],
        ]);
    }

    /**
     * Display single submission detail.
     */
    public function show($id)
    {
        $submission = $this->modelClass::find($id);
        if (!$submission) {
            return back()->withMessage(__('wncms::word.model_not_found', [
                'model_name' => __('wncms::word.' . $this->singular),
            ]));
        }

        return $this->view('wncms-contact-forms::backend.contact_form_submissions.show', [
            'page_title' => wncms_model_word('contact_form_submission', 'management'),
            'contact_form_submission' => $submission,
        ]);
    }

    /**
     * Export submissions (selected/current/all) into specified file format.
     */
    public function export(Request $request, string $type)
    {
        $extension = $request->format ?? 'xlsx';
        $formats = [
            'csv' => \Maatwebsite\Excel\Excel::CSV,
            'xlsx' => \Maatwebsite\Excel\Excel::XLSX,
            'xls' => \Maatwebsite\Excel\Excel::XLS,
            'tsv' => \Maatwebsite\Excel\Excel::TSV,
            'ods' => \Maatwebsite\Excel\Excel::ODS,
            'html' => \Maatwebsite\Excel\Excel::HTML,
            'mpdf' => \Maatwebsite\Excel\Excel::MPDF,
            'dompdf' => \Maatwebsite\Excel\Excel::DOMPDF,
            'tcpdf' => \Maatwebsite\Excel\Excel::TCPDF,
        ];
        $format = $formats[$extension] ?? \Maatwebsite\Excel\Excel::XLSX;
        $fileName = 'contact_form_data.' . $extension;

        $q = $this->modelClass::query();

        // Determine export type
        if ($type === 'selected') {
            $ids = array_filter(explode(',', $request->modelIds ?? ''));
            $q->whereIn('id', $ids);
            $submissions = $q->get();
        } else {
            if ($request->keyword) {
                $q->where('content', 'like', "%{$request->keyword}%");
            }

            if ($request->order && in_array($request->order, $this->modelClass::ORDERS ?? [])) {
                $q->orderBy($request->order, $request->sort === 'asc' ? 'asc' : 'desc');
            }

            $q->orderBy('id', 'desc');

            if ($type === 'current_page') {
                $submissions = $q->paginate($request->page_size ?? 20)->items();
            } else {
                $submissions = $q->get();
            }
        }

        // Collect all field keys
        $allKeys = collect();
        foreach ($submissions as $submission) {
            $allKeys = $allKeys->merge(array_keys($submission->content ?? []));
        }

        $allKeys = $allKeys->unique()->sort()->toArray();

        return Excel::download(
            new ContactFormSubmissionExport($allKeys, $submissions),
            $fileName,
            $format
        );
    }

    public function edit($id)
    {
        $submission = $this->modelClass::find($id);
        if (!$submission) {
            return back()->withMessage(__('wncms::word.model_not_found', [
                'model_name' => __('wncms::word.' . $this->singular),
            ]));
        }

        return $this->view('wncms-contact-forms::backend.contact_form_submissions.edit', [
            'page_title' => wncms_model_word('contact_form_submission', 'management'),
            'contact_form_submission' => $submission,
            'statuses' => wncms()->getModel('contact_form_submission')::STATUSES,
        ]);
    }

    public function update(Request $request, $id)
    {
        $submission = $this->modelClass::find($id);
        if (!$submission) {
            return back()->withMessage(__('wncms::word.model_not_found', [
                'model_name' => __('wncms::word.' . $this->singular),
            ]));
        }

        $submission->update([
            'status' => $request->status,
            'reply' => $request->reply,
            'remark' => $request->remark,
        ]);

        return back()->withMessage(__('wncms::word.successfully_updated', [
            'model_name' => __('wncms::word.' . $this->singular),
        ]));
    }
}
