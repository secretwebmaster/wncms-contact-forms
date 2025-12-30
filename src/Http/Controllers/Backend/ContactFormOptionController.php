<?php

namespace Secretwebmaster\WncmsContactForms\Http\Controllers\Backend;

use Illuminate\Http\Request;
use Wncms\Http\Controllers\Backend\BackendController;

class ContactFormOptionController extends BackendController
{
    protected string $modelClass = \Secretwebmaster\WncmsContactForms\Models\ContactFormOption::class;
    protected array $cacheTags = ['contact_forms', 'contact_form_options'];
    protected string $singular = 'contact_form_option';
    protected string $plural = 'contact_form_options';

    /**
     * Display list of all contact form options.
     */
    public function index(Request $request)
    {
        $q = $this->modelClass::query();

        if ($request->keyword) {
            $q->where(function ($subq) use ($request) {
                $subq->orWhere('id', $request->keyword)
                    ->orWhere('name', 'like', "%{$request->keyword}%")
                    ->orWhere('display_name', 'like', "%{$request->keyword}%")
                    ->orWhere('placeholder', 'like', "%{$request->keyword}%")
                    ->orWhere('type', 'like', "%{$request->keyword}%");
            });
        }

        $q->orderBy('id', 'desc');

        $contactFormOptions = $q->paginate($request->page_size ?? 50);

        return $this->view('wncms-contact-forms::backend.contact_form_options.index', [
            'page_title'            => wncms_model_word('contact_form_option', 'management'),
            'contact_form_options'  => $contactFormOptions,
            'types'                 => $this->modelClass::TYPES,
        ]);
    }

    /**
     * Show create or clone form.
     */
    public function create($id = null)
    {
        if ($id) {
            $contactFormOption = $this->modelClass::find($id);
            if (!$contactFormOption) {
                return back()->withMessage(__('wncms::word.model_not_found', [
                    'model_name' => __('wncms::word.' . $this->singular),
                ]));
            }
        } else {
            $contactFormOption = new $this->modelClass;
        }

        return $this->view('wncms-contact-forms::backend.contact_form_options.create', [
            'page_title'           => wncms_model_word('contact_form_option', 'management'),
            'contact_form_option'  => $contactFormOption,
            'types'                => $this->modelClass::TYPES,
        ]);
    }

    /**
     * Store a new contact form option.
     */
    public function store(Request $request)
    {
        $contactFormOption = $this->modelClass::create([
            'name'          => $request->name,
            'type'          => $request->type,
            'display_name'  => $request->display_name,
            'placeholder'   => $request->placeholder,
            'default_value' => $request->default_value,
            'options'       => $request->options,
        ]);

        $this->flush();

        return redirect()->route('contact_form_options.edit', [
            'id' => $contactFormOption,
        ])->withMessage(__('wncms::word.successfully_created'));
    }

    /**
     * Edit an existing contact form option.
     */
    public function edit($id)
    {
        $contactFormOption = $this->modelClass::find($id);
        if (!$contactFormOption) {
            return back()->withMessage(__('wncms::word.model_not_found', [
                'model_name' => __('wncms::word.' . $this->singular),
            ]));
        }

        return $this->view('wncms-contact-forms::backend.contact_form_options.edit', [
            'page_title'           => wncms_model_word('contact_form_option', 'management'),
            'contact_form_option'  => $contactFormOption,
            'types'                => $this->modelClass::TYPES,
        ]);
    }

    /**
     * Update existing contact form option.
     */
    public function update(Request $request, $id)
    {
        $contactFormOption = $this->modelClass::find($id);
        if (!$contactFormOption) {
            return back()->withMessage(__('wncms::word.model_not_found', [
                'model_name' => __('wncms::word.' . $this->singular),
            ]));
        }

        $contactFormOption->update([
            'name'          => $request->name,
            'type'          => $request->type,
            'display_name'  => $request->display_name,
            'placeholder'   => $request->placeholder,
            'default_value' => $request->default_value,
            'options'       => $request->options,
        ]);

        $this->flush();

        return redirect()->route('contact_form_options.edit', [
            'id' => $contactFormOption,
        ])->withMessage(__('wncms::word.successfully_updated'));
    }
}
