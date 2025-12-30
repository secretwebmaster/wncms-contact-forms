@php
    $renderOptions = $renderOptions ?? [];
    $captchaOptions = $renderOptions['captcha'] ?? [];
@endphp

<div id="wncms-contact-form-{{ $contactForm->id }}" class="wncms-contact-form-wrapper">

    @if (empty($hideContactFormTitle))
        <div class="wncms-contact-form-title fw-bold mb-4">
            {{ $contactForm?->title }}
        </div>
    @endif

    <form id="contact_form_{{ $contactForm->id }}" class="wncms-contact-form form-submit-init" novalidate>
        @csrf

        <input type="hidden" name="contact_form_id" value="{{ $contactForm->id }}" class="wncms-contact-form-id">
        <input type="hidden" name="current_url" value="{{ request()->fullUrl() }}" class="wncms-contact-form-current-url">

        <div class="wncms-contact-form-body row g-4">

            @foreach ($contactForm->options->sortBy('pivot.order') ?? [] as $option)
                <div class="wncms-contact-form-field col-12" data-type="{{ $option->type }}" data-name="{{ $option->name }}">
                    <div class="wncms-contact-form-group form-group">

                        @if ($option->type !== 'hidden')
                            <label for="{{ $option->name }}" class="wncms-contact-form-label form-label">
                                {{ $option->display_name }}<span class="wncms-contact-form-label-colon form-label-colon">:</span>
                            </label>
                        @endif

                        @switch($option->type)
                            @case('utm_trackers')
                                @foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'] as $utm)
                                    <input type="hidden" name="{{ $utm }}" id="{{ $utm }}" class="wncms-contact-form-utm">
                                @endforeach
                            @break

                            @case('hidden')
                                <input type="hidden" name="{{ $option->name }}" value="{{ $option->default_value }}" class="wncms-contact-form-hidden">
                            @break

                            @case('text')
                                <input type="text"
                                    class="wncms-contact-form-input form-control form-control-sm"
                                    name="{{ $option->name }}"
                                    placeholder="{{ $option->placeholder }}"
                                    value="{{ $option->default_value }}"
                                    @if ($option->pivot->is_required) required @endif>
                            @break

                            @case('textarea')
                                <textarea name="{{ $option->name }}"
                                    class="wncms-contact-form-textarea form-control form-control-sm"
                                    placeholder="{{ $option->placeholder }}"
                                    @if ($option->pivot->is_required) required @endif>{{ $option->default_value }}</textarea>
                            @break

                            @case('select')
                                <select name="{{ $option->name }}"
                                    class="wncms-contact-form-select form-select form-select-sm"
                                    @if ($option->pivot->is_required) required @endif>
                                    <option value="">@lang('wncms::word.please_select'){{ $option->display_name }}</option>
                                    @foreach (explode("\r\n", $option->options) as $optionOption)
                                        @php $pair = explode('|', $optionOption); @endphp
                                        <option value="{{ $pair[0] }}">{{ $pair[1] ?? $pair[0] }}</option>
                                    @endforeach
                                </select>
                            @break

                            @case('checkbox')
                                <div class="wncms-contact-form-checkbox-group">
                                    @foreach (explode("\r\n", $option->options) as $optionOption)
                                        @php $pair = explode('|', $optionOption); @endphp
                                        <div class="wncms-contact-form-checkbox form-check form-check-inline">
                                            <input class="wncms-contact-form-checkbox-input form-check-input"
                                                type="checkbox"
                                                name="{{ $option->name }}"
                                                value="{{ $pair[0] }}"
                                                @if ($option->pivot->is_required) required @endif>
                                            <label class="wncms-contact-form-checkbox-label form-check-label">{{ $pair[1] ?? $pair[0] }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            @break

                            @case('radio')
                                <div class="wncms-contact-form-radio-group">
                                    @foreach (explode("\r\n", $option->options) as $optionOption)
                                        @php $pair = explode('|', $optionOption); @endphp
                                        <div class="wncms-contact-form-radio form-check form-check-inline">
                                            <input class="wncms-contact-form-radio-input form-check-input"
                                                type="radio"
                                                name="{{ $option->name }}"
                                                value="{{ $pair[0] }}"
                                                @if ($option->pivot->is_required) required @endif>
                                            <label class="wncms-contact-form-radio-label form-check-label">{{ $pair[1] ?? $pair[0] }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            @break

                            @case('captcha')
                                <input type="text"
                                    name="{{ $option->name }}"
                                    class="wncms-contact-form-input form-control form-control-sm"
                                    placeholder="{{ $option->placeholder }}"
                                    @if ($option->pivot->is_required) required @endif>

                                @php
                                    $captchaUrl = route('frontend.contact_forms.captcha', $captchaOptions);
                                @endphp

                                <img
                                    src="{{ $captchaUrl }}"
                                    data-base="{{ $captchaUrl }}"
                                    onclick="this.src = this.dataset.base + (this.dataset.base.includes('?') ? '&' : '?') + '_=' + Date.now();"
                                    style="cursor:pointer;">
                            @break
                        @endswitch

                    </div>

                    <div class="wncms-contact-form-error form-error-message" style="display:none;">
                        @lang('wncms::word.this_field_is_required')
                    </div>
                </div>
            @endforeach

            <div class="wncms-contact-form-actions col-12">
                <div class="wncms-contact-form-submit-group form-group">
                    <button type="button"
                        class="wncms-contact-form-submit-btn btn btn-primary contact-submit-btn"
                        data-route="{{ route('frontend.contact_forms.submit_ajax') }}"
                        data-original-text="@lang('wncms::word.submit')"
                        data-loading-text="@lang('wncms::word.loading').."
                        data-success-text="@lang('wncms::word.submitted')"
                        data-fail-text="@lang('wncms::word.fail_to_submit')">
                        @lang('wncms::word.submit')
                    </button>
                </div>

                <div class="wncms-contact-form-result form-result mt-4"></div>
            </div>

        </div>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // const wrapper = document.getElementById("wncms-contact-form-{{ $contactForm->id }}");
        // if (!wrapper) return;

        const form = document.getElementById("contact_form_{{ $contactForm->id }}");
        if (!form) return;

        const button = form.querySelector(".contact-submit-btn");
        const resultDiv = form.querySelector(".form-result");
        const tokenEl = form.querySelector('input[name="_token"]');

        if (!button) return;
        if (!resultDiv) return;
        if (!tokenEl) return;

        const csrfToken = tokenEl.value;

        button.addEventListener("click", async function(e) {
            e.preventDefault();

            const originalText = button.dataset.originalText || button.textContent;
            const loadingText = button.dataset.loadingText || originalText;
            const successText = button.dataset.successText || originalText;
            const failText = button.dataset.failText || originalText;
            const confirmText = button.dataset.confirmText;
            const route = button.dataset.route;

            if (confirmText && !confirm(confirmText)) return;

            button.disabled = true;
            button.textContent = loadingText;
            resultDiv.innerHTML = "";

            let valid = true;
            form.querySelectorAll(":required").forEach(el => {
                const errorDiv = el.closest(".col-12")?.querySelector(".form-error-message");
                if (!errorDiv) return;

                if (el.type === "checkbox") {
                    const group = form.querySelectorAll(`input[name="${el.name}"]:checked`);
                    if (group.length === 0) {
                        valid = false;
                        errorDiv.style.display = "block";
                    } else {
                        errorDiv.style.display = "none";
                    }
                } else if (el.type === "radio") {
                    const group = form.querySelectorAll(`input[name="${el.name}"]:checked`);
                    if (group.length === 0) {
                        valid = false;
                        errorDiv.style.display = "block";
                    } else {
                        errorDiv.style.display = "none";
                    }
                } else if (!String(el.value || "").trim()) {
                    valid = false;
                    errorDiv.style.display = "block";
                } else {
                    errorDiv.style.display = "none";
                }
            });

            if (!valid) {
                button.disabled = false;
                button.textContent = failText;
                return;
            }

            const formData = new URLSearchParams(new FormData(form)).toString();

            const payload = new URLSearchParams();
            payload.append("formData", formData);
            payload.append("is_ajax", "true");

            try {
                const response = await fetch(route, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: payload.toString()
                });

                const data = await response.json();

                if (data.status === "success") {
                    button.textContent = successText;
                    resultDiv.innerHTML = `<div class="text-success">${data.message}</div>`;

                    // clear inputs
                    form.querySelectorAll('input, textarea, select').forEach(el => {
                        if (el.type === 'hidden') return;
                        if (el.type === 'checkbox' || el.type === 'radio') {
                            el.checked = false;
                        } else {
                            el.value = '';
                        }
                    });

                    // reload captcha if exists
                    const captchaImg = form.querySelector('img[data-base]');
                    if (captchaImg) {
                        captchaImg.src = captchaImg.dataset.base +
                            (captchaImg.dataset.base.includes('?') ? '&' : '?') +
                            '_=' + Date.now();
                    }

                    if (typeof customSuccessAction === "function") customSuccessAction();
                } else {
                    button.textContent = failText;
                    resultDiv.innerHTML = `<div class="text-danger">${data.message}</div>`;
                    if (typeof customFailAction === "function") customFailAction();
                }
            } catch (err) {
                console.error("Contact form error:", err);
                button.textContent = failText;
                resultDiv.innerHTML = `<div class="text-danger">Error submitting form.</div>`;
                if (typeof customFailAction === "function") customFailAction();
            }

            button.disabled = false;
        });
    });
</script>
