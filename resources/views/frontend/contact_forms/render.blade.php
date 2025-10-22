@if(empty($hideContactFormTitle))
<h3 class="title fw-bold mb-4">{{ $contactForm?->title }}</h3>
@endif

<form id="contact_form_{{ $contactForm->id }}" class="form-submit-init" novalidate>
    @csrf

    <input type="hidden" name="contact_form_id" value="{{ $contactForm->id }}">
    <input type="hidden" name="current_url" value="{{ request()->fullUrl() }}">

    <div class="row g-4">

        @foreach($contactForm->options->sortBy('pivot.order') ?? [] as $option)
            <div class="col-12" data-type="{{ $option->type }}" data-name="{{ $option->name }}">
                <div class="form-group">
                    <label for="{{ $option->name }}" class="form-label">
                        {{ $option->display_name }}<span class="form-label-colon">:</span>
                    </label>

                    @switch($option->type)
                        @case('utm_trackers')
                            @foreach(['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'] as $utm)
                                <input type="hidden" name="{{ $utm }}" id="{{ $utm }}">
                            @endforeach
                            @break

                        @case('hidden')
                            <input type="hidden" name="{{ $option->name }}" value="{{ $option->default_value }}">
                            @break

                        @case('text')
                            <input type="text" class="form-control form-control-sm"
                                name="{{ $option->name }}"
                                placeholder="{{ $option->placeholder }}"
                                value="{{ $option->default_value }}"
                                @if($option->pivot->is_required) required @endif>
                            @break

                        @case('textarea')
                            <textarea name="{{ $option->name }}" class="form-control form-control-sm"
                                placeholder="{{ $option->placeholder }}"
                                @if($option->pivot->is_required) required @endif>{{ $option->default_value }}</textarea>
                            @break

                        @case('select')
                            <select name="{{ $option->name }}" class="form-select form-select-sm"
                                @if($option->pivot->is_required) required @endif>
                                <option value="">@lang('wncms::word.please_select'){{ $option->display_name }}</option>
                                @foreach(explode("\r\n", $option->options) as $optionOption)
                                    @php $pair = explode('|', $optionOption); @endphp
                                    <option value="{{ $pair[0] }}">{{ $pair[1] ?? $pair[0] }}</option>
                                @endforeach
                            </select>
                            @break

                        @case('checkbox')
                            @foreach(explode("\r\n", $option->options) as $optionOption)
                                @php $pair = explode('|', $optionOption); @endphp
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="{{ $option->name }}"
                                        value="{{ $pair[0] }}" @if($option->pivot->is_required) required @endif>
                                    <label class="form-check-label">{{ $pair[1] ?? $pair[0] }}</label>
                                </div>
                            @endforeach
                            @break

                        @case('radio')
                            @foreach(explode("\r\n", $option->options) as $optionOption)
                                @php $pair = explode('|', $optionOption); @endphp
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="{{ $option->name }}"
                                        value="{{ $pair[0] }}" @if($option->pivot->is_required) required @endif>
                                    <label class="form-check-label">{{ $pair[1] ?? $pair[0] }}</label>
                                </div>
                            @endforeach
                            @break
                    @endswitch
                </div>
                <div class="form-error-message" style="display:none;">@lang('wncms::word.this_field_is_required')</div>
            </div>
        @endforeach

        <div class="col-12">
            <div class="form-group">
                <button type="button" class="btn btn-primary contact-submit-btn"
                    data-route="{{ route('frontend.contact_forms.submit_ajax') }}"
                    data-original-text="@lang('wncms::word.submit')"
                    data-loading-text="@lang('wncms::word.loading').."
                    data-success-text="@lang('wncms::word.submitted')"
                    data-fail-text="@lang('wncms::word.fail_to_submit')">
                    @lang('wncms::word.submit')
                </button>
            </div>
            <div class="form-result mt-4"></div>
        </div>
    </div>
</form>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("contact_form_{{ $contactForm->id }}");
    if (!form) return;

    const button = form.querySelector(".contact-submit-btn");
    const resultDiv = form.querySelector(".form-result");
    const csrfToken = form.querySelector('input[name="_token"]').value;

    button.addEventListener("click", async function (e) {
        e.preventDefault();

        const originalText = button.dataset.originalText || button.textContent;
        const loadingText = button.dataset.loadingText || originalText;
        const successText = button.dataset.successText || originalText;
        const failText = button.dataset.failText || originalText;
        const confirmText = button.dataset.confirmText;
        const route = button.dataset.route;

        // confirm dialog if set
        if (confirmText && !confirm(confirmText)) return;

        button.disabled = true;
        button.textContent = loadingText;
        resultDiv.innerHTML = "";

        // Validate required fields
        let valid = true;
        form.querySelectorAll(":required").forEach(el => {
            const errorDiv = el.closest(".col-12")?.querySelector(".form-error-message");
            if (!errorDiv) return;

            if (el.type === "checkbox") {
                const group = form.querySelectorAll(`input[name="${el.name}"]:checked`);
                if (group.length === 0) { valid = false; errorDiv.style.display = "block"; }
                else { errorDiv.style.display = "none"; }
            }
            else if (el.type === "radio") {
                const group = form.querySelectorAll(`input[name="${el.name}"]:checked`);
                if (group.length === 0) { valid = false; errorDiv.style.display = "block"; }
                else { errorDiv.style.display = "none"; }
            }
            else if (!el.value.trim()) {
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

        // Serialize form (like wncms.js does)
        const formData = new URLSearchParams(new FormData(form)).toString();

        const payload = new URLSearchParams();
        payload.append("formData", formData);
        payload.append("is_ajax", "true");

        try {
            const response = await fetch(route, {
                method: "POST",
                headers: { "X-CSRF-TOKEN": csrfToken, "Content-Type": "application/x-www-form-urlencoded" },
                body: payload.toString()
            });

            const data = await response.json();

            if (data.status === "success") {
                button.textContent = successText;
                resultDiv.innerHTML = `<div class="text-success">${data.message}</div>`;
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
