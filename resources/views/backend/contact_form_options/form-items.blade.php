<div class="card-body border-top p-3 p-md-9">

    {{-- name --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label required fw-bold fs-6">@lang('wncms-contact-forms::word.name')</label>
        <div class="col-lg-9 fv-row">
            <input type="text" name="name" class="form-control form-control-sm" value="{{ old('name', $contact_form_option->name ?? null) }}" required>
        </div>
    </div>

    {{-- type --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label required fw-bold fs-6">@lang('wncms-contact-forms::word.type')</label>
        <div class="col-lg-9 fv-row">
            <select name="type" class="form-select form-select-sm" required>
                <option value="">@lang('wncms-contact-forms::word.please_select') @lang('wncms-contact-forms::word.type')</option>
                @foreach ($types ?? [] as $type)
                    <option value="{{ $type }}" {{ $type === old('type', $contact_form_option->type ?? null) ? 'selected' : '' }}>
                        @lang('wncms-contact-forms::word.option_type_' . $type)
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- display_name --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label fw-bold fs-6">@lang('wncms-contact-forms::word.display_name')</label>
        <div class="col-lg-9 fv-row">
            <input type="text" name="display_name" class="form-control form-control-sm" value="{{ old('display_name', $contact_form_option->display_name ?? null) }}">
        </div>
    </div>

    {{-- placeholder --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label fw-bold fs-6">@lang('wncms-contact-forms::word.placeholder')</label>
        <div class="col-lg-9 fv-row">
            <input type="text" name="placeholder" class="form-control form-control-sm" value="{{ old('placeholder', $contact_form_option->placeholder ?? null) }}">
        </div>
    </div>

    {{-- default_value --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label fw-bold fs-6">@lang('wncms-contact-forms::word.default_value')</label>
        <div class="col-lg-9 fv-row">
            <input type="text" name="default_value" class="form-control form-control-sm" value="{{ old('default_value', $contact_form_option->default_value ?? null) }}">
        </div>
    </div>

    {{-- options (only meaningful for select / radio / checkbox) --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label fw-bold fs-6">
            @lang('wncms-contact-forms::word.options')
        </label>
        <div class="col-lg-9 fv-row">
            <textarea
                name="options"
                class="form-control"
                rows="6"
                placeholder="value1|Label 1&#10;value2|Label 2&#10;value3">{{ old('options', $contact_form_option->options ?? '') }}</textarea>
            <div class="form-text">
                @lang('wncms-contact-forms::word.one_option_per_line')
            </div>
        </div>
    </div>

</div>
