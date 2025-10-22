<?php

namespace Secretwebmaster\WncmsContactForms\Http\Controllers\Backend;

use Illuminate\Http\Request;
use Wncms\Http\Controllers\Backend\BackendController;

class ContactFormController extends BackendController
{
    protected string $modelClass = \Secretwebmaster\WncmsContactForms\Models\ContactForm::class;
    protected array $cacheTags = ['contact_forms'];
    protected string $singular = 'contact_form';
    protected string $plural = 'contact_forms';

    /**
     * Display a paginated list of contact forms.
     */
    public function index(Request $request)
    {
        $q = $this->modelClass::query();

        if ($request->keyword) {
            $q->where(function ($subq) use ($request) {
                $subq->orWhere('id', $request->keyword)
                    ->orWhere('name', 'like', "%{$request->keyword}%")
                    ->orWhere('title', 'like', "%{$request->keyword}%")
                    ->orWhere('description', 'like', "%{$request->keyword}%")
                    ->orWhere('remark', 'like', "%{$request->keyword}%");
            });
        }

        $q->orderBy('id', 'desc');

        $contactForms = $q->paginate($request->page_size ?? 20);

        return $this->view('wncms-contact-forms::backend.contact_forms.index', [
            'page_title'    => wncms_model_word('contact_form', 'management'),
            'contact_forms' => $contactForms,
        ]);
    }

    /**
     * Show the create or clone form page.
     */
    public function create($id = null)
    {
        if ($id) {
            $contactForm = $this->modelClass::find($id);
            if (!$contactForm) {
                return back()->withMessage(__('wncms::word.model_not_found', [
                    'model_name' => __('wncms::word.' . $this->singular),
                ]));
            }
        } else {
            $contactForm = new $this->modelClass;
        }

        $options = wncms()->getModelClass('contact_form_option')::all();

        return $this->view('wncms-contact-forms::backend.contact_forms.create', [
            'page_title'   => wncms_model_word('contact_form', 'management'),
            'contact_form' => $contactForm,
            'options'      => $options,
        ]);
    }

    /**
     * Store a newly created contact form.
     */
    public function store(Request $request)
    {
        $contactForm = $this->modelClass::create([
            'name'           => $request->name,
            'title'          => $request->title,
            'description'    => $request->description,
            'remark'         => $request->remark,
            'success_action' => $request->success_action,
            'fail_action'    => $request->fail_action,
        ]);

        // Handle option relationship
        $optionData = [];
        $order = 1;
        foreach ($request->options ?? [] as $optionInput) {
            if (!empty($optionInput['option_id'])) {
                $optionData[$optionInput['option_id']] = [
                    'order'       => $order,
                    'is_required' => !empty($optionInput['option_is_required']),
                ];
                $order++;
            }
        }

        if (!empty($optionData)) {
            $contactForm->options()->sync($optionData);
        }

        $this->flush();

        return redirect()->route($this->plural . '.edit', ['id' => $contactForm])
            ->withMessage(__('wncms::word.successfully_created'));
    }

    /**
     * Show edit page for existing contact form.
     */
    public function edit($id)
    {
        $contactForm = $this->modelClass::find($id);
        if (!$contactForm) {
            return back()->withMessage(__('wncms::word.model_not_found', [
                'model_name' => __('wncms::word.' . $this->singular),
            ]));
        }

        $allOptions = wncms()->getModelClass('contact_form_option')::all();
        $existingOrder = $contactForm->options->pluck('pivot.order', 'id')->toArray();

        $options = $allOptions->map(function ($item) use ($existingOrder) {
            $item->order = $existingOrder[$item->id] ?? 99999;
            return $item;
        })->sortBy('order');

        return $this->view('wncms-contact-forms::backend.contact_forms.edit', [
            'page_title'   => wncms_model_word('contact_form', 'management'),
            'contact_form' => $contactForm,
            'options'      => $options,
        ]);
    }

    /**
     * Update an existing contact form.
     */
    public function update(Request $request, $id)
    {
        $contactForm = $this->modelClass::find($id);
        if (!$contactForm) {
            return back()->withMessage(__('wncms::word.model_not_found', [
                'model_name' => __('wncms::word.' . $this->singular),
            ]));
        }

        $contactForm->update([
            'name'           => $request->name,
            'title'          => $request->title,
            'description'    => $request->description,
            'remark'         => $request->remark,
            'success_action' => $request->success_action,
            'fail_action'    => $request->fail_action,
        ]);

        // Handle option relationship updates
        $optionData = [];
        $order = 1;
        foreach ($request->options ?? [] as $optionInput) {
            if (!empty($optionInput['option_id'])) {
                $optionData[$optionInput['option_id']] = [
                    'order'       => $order,
                    'is_required' => !empty($optionInput['option_is_required']),
                ];
                $order++;
            }
        }

        if (!empty($optionData)) {
            $contactForm->options()->sync($optionData);
        }

        $this->flush();

        return redirect()->route('contact_forms.edit', ['id' => $contactForm])
            ->withMessage(__('wncms::word.successfully_updated'));
    }
}
