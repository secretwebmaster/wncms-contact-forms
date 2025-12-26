@extends('wncms::layouts.backend')

@section('content')

@include('wncms::backend.parts.message')

<div class="card">
    <div class="card-header border-0 cursor-pointer px-3 px-md-9">
        <div class="card-title m-0">
            <h3 class="fw-bolder m-0">{{ wncms_model_word('contact_form_option', 'edit') }}</h3>
        </div>
    </div>

    <div class="collapse show">
        <form class="form" method="POST" action="{{ route('contact_form_options.update', $contact_form_option) }}">
            @csrf
            @method('PATCH')

            @include('wncms-contact-forms::backend.contact_form_options.form-items', [
                'contact_form_option' => $contact_form_option,
            ])

            <div class="card-footer d-flex justify-content-end py-6 px-9">
                <button type="submit" wncms-btn-loading class="btn btn-primary wncms-submit">
                    @include('wncms::backend.parts.submit', ['label' => __('wncms::word.edit')])
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
