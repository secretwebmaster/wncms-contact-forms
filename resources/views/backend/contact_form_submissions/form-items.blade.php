<div class="card-body border-top p-3 p-md-9">

    {{-- Contact Form --}}
    @if (!empty($contact_form_submission->contact_form))
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label fw-bold fs-6">
                @lang('wncms-contact-forms::word.contact_form')
            </label>
            <div class="col-lg-9 fv-row pt-2">
                <span class="fw-bold">{{ $contact_form_submission->contact_form->title ?? '#' }}</span>
                <span class="text-muted ms-2">#{{ $contact_form_submission->contact_form_id }}</span>
            </div>
        </div>
    @endif

    {{-- Submitted Content (JSON, readonly) --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label fw-bold fs-6">
            @lang('wncms-contact-forms::word.content')
        </label>
        <div class="col-lg-9 fv-row">
            <table class="table table-sm table-bordered align-middle text-nowrap mb-0 font-monospace border border-3 border-dark">
                <thead>
                    <tr class="table-dark text-gray-100">
                        <th>@lang('wncms-contact-forms::word.key')</th>
                        <th>@lang('wncms-contact-forms::word.value')</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contact_form_submission->content as $key => $value)
                        <tr>
                            <td class="align-middle font-monospace">{{ $key }}</td>
                            <td class="align-middle font-monospace">
                                @if (is_array($value) || is_object($value))
                                    <pre class="mb-0">{{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                @else
                                    {{ $value }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Status --}}
    @if (!empty($statuses))
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label required fw-bold fs-6" for="status">
                @lang('wncms-contact-forms::word.status')
            </label>
            <div class="col-lg-9 fv-row">
                <select id="status" name="status" class="form-select form-select-sm" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}"
                            {{ $status === old('status', $contact_form_submission->status ?? 'unread') ? 'selected' : '' }}>
                            @lang('wncms-contact-forms::word.' . $status)
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif

    {{-- Reply (visible to user) --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label fw-bold fs-6" for="reply">
            @lang('wncms-contact-forms::word.reply')
        </label>
        <div class="col-lg-9 fv-row">
            <textarea id="reply"
                name="reply"
                class="form-control form-control-sm"
                rows="6"
                placeholder="@lang('wncms-contact-forms::word.reply_to_user')">{{ old('reply', $contact_form_submission->reply ?? '') }}</textarea>
        </div>
    </div>

    {{-- Internal Remark --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label fw-bold fs-6" for="remark">
            @lang('wncms-contact-forms::word.remark')
        </label>
        <div class="col-lg-9 fv-row">
            <textarea id="remark"
                name="remark"
                class="form-control form-control-sm"
                rows="4"
                placeholder="@lang('wncms-contact-forms::word.internal_note')">{{ old('remark', $contact_form_submission->remark ?? '') }}</textarea>
        </div>
    </div>

    @foreach (['created_at', 'updated_at'] as $field)
        {{-- text_example --}}
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label fw-bold fs-6" for="{{ $field }}">@lang('wncms::word.' . $field)</label>
            <div class="col-lg-9 fv-row">
                <input id="{{ $field }}" type="text" name="{{ $field }}" class="form-control form-control-sm" value="{{ old($field, $contact_form_submission->{$field} ?? null) }}" disabled />
            </div>
        </div>
    @endforeach

</div>

@include('wncms::backend.common.developer-hints')
