<?php

namespace Secretwebmaster\WncmsContactForms\Resources;

use Secretwebmaster\WncmsContactForms\Models\ContactForm;

class ContactFormResource
{
    protected ContactForm $form;
    protected ?string $currentUrl;

    public function __construct(ContactForm $form, ?string $currentUrl = null)
    {
        $this->form = $form;

        $this->currentUrl = $currentUrl ?? (function () {
            try {
                return request()->fullUrl();
            } catch (\Throwable) {
                return null;
            }
        })();
    }

    /**
     * Export contact form as pure array schema
     */
    public function data(): array
    {
        return [
            'id' => $this->form->id,
            'name' => $this->form->name,
            'title' => $this->form->title,
            'description' => $this->form->description,

            'meta' => [
                'submit_route'   => route('frontend.contact_forms.submit_ajax'),
                'success_action' => $this->form->success_action,
                'fail_action'    => $this->form->fail_action,
            ],

            'system_fields' => $this->systemFields(),
            'fields'        => $this->fields(),
        ];
    }

    /**
     * Hidden/system fields always injected
     */
    protected function systemFields(): array
    {
        return [
            [
                'name'  => 'contact_form_id',
                'type'  => 'hidden',
                'value' => $this->form->id,
            ],
            [
                'name'  => 'current_url',
                'type'  => 'hidden',
                'value' => $this->currentUrl,
            ],
        ];
    }

    /**
     * User-defined fields (options)
     */
    protected function fields(): array
    {
        return $this->form->options
            ->sortBy('pivot.order')
            ->values()
            ->map(function ($option) {
                return [
                    'name'        => $option->name,
                    'type'        => $option->type,
                    'label'       => $option->display_name,
                    'placeholder' => $option->placeholder,
                    'default'     => $option->default_value,
                    'required'    => (bool) $option->pivot->is_required,
                    'options'     => $this->parseOptions($option),
                    'attributes'  => [],
                ];
            })
            ->toArray();
    }

    /**
     * Parse select / checkbox / radio options
     */
    protected function parseOptions($option): ?array
    {
        if (!$option->options) {
            return null;
        }

        return collect(explode("\r\n", $option->options))
            ->map(function ($line) {
                [$value, $label] = array_pad(explode('|', $line, 2), 2, null);

                return [
                    'value' => $value,
                    'label' => $label ?? $value,
                ];
            })
            ->toArray();
    }
}
