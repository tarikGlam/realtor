@extends('frontend.themes.default.layouts.master')

@section('title', 'Career — {{ config('cms.company_name') }} Properties')

@section('content')

{{-- ─── Hero Section ─── --}}
<div id="hero">
    <div id="hero-styles">
        <div id="hero-caption"
             class="parallax-onscroll text-align-center"
             style="background-image: url('{{ asset('frontend/images/bg/career.jpg') }}'); background-size: cover;">
            <div class="inner">
                <h1 class="hero-title bg-dark" style="color: #111">Career</h1>
            </div>
        </div>
    </div>
</div>

{{-- ─── Main Content ─── --}}
<div id="main-content">
    <div id="main-page-content">
        <div class="white-section-wrapper" style="background-color: #fff;">
            <div class="white-section-container">
                <div class="vc_row white-section row_padding_top row_padding_bottom change-header-color" data-bgcolor="#fff">

                    {{-- ── Left: Vacancies ── --}}
                    <div class="one_half">
                        <h5 class="has-mask">
                            <span><span>Vacancies</span></span>
                        </h5>
                        <hr class="white-line has-animation animated">
                        <br><br>

                        <div class="row">
                            <div class="col-12">
                                @if(isset($vacancies) && $vacancies->count())
                                    @foreach($vacancies as $vacancy)
                                        <div class="vacancy-item mb-4">
                                            <h4>{{ $vacancy->title }}</h4>
                                            <p class="vacancy-meta">
                                                <span>{{ $vacancy->department }}</span> &nbsp;|&nbsp;
                                                <span>{{ $vacancy->type }}</span>
                                            </p>
                                            <p>{{ $vacancy->description }}</p>
                                        </div>
                                    @endforeach
                                @else
                                    <h4>Sorry, no vacancies at the moment.</h4>
                                @endif
                            </div>
                        </div>

                        <div class="project-list"></div>
                    </div>

                    {{-- ── Right: Send CV Form ── --}}
                    <div class="one_half last">
                        <h5 class="has-mask">
                            <span>Send Your CV</span>
                        </h5>
                        <hr class="white-line has-animation animated">
                        <br><br>

                        {{-- Success / Error Alerts --}}
                        @if(session('success'))
                            <div class="alert alert-success mb-3">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger mb-3">{{ session('error') }}</div>
                        @endif

                        <form method="POST"
                              action="{{ url('/send-cv') }}"
                              name="contactform"
                              id="cv-form"
                              enctype="multipart/form-data">
                            @csrf

                            {{-- CV Upload --}}
                            <div class="cv-box has-animation animated" data-delay="150">
                                <input name="cv"
                                       type="file"
                                       id="cv"
                                       accept="application/pdf"
                                       @class(['is-invalid' => $errors->has('cv')])>
                                <label class="input_label"></label>
                                Attach your CV in PDF format
                                @error('cv')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <br><br>

                            {{-- Name --}}
                            <div class="name-box has-animation animated" data-delay="100">
                                <input name="name"
                                       type="text"
                                       id="name"
                                       value="{{ old('name') }}"
                                       placeholder="What's Your Name"
                                       @class(['is-invalid' => $errors->has('name')])>
                                <label class="input_label"></label>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Phone --}}
                            <div class="phone-box has-animation" data-delay="100">
                                <input name="phone"
                                       type="text"
                                       id="phone"
                                       value="{{ old('phone') }}"
                                       placeholder="Your Phone"
                                       @class(['is-invalid' => $errors->has('phone')])>
                                <label class="input_label"></label>
                                @error('phone')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>



                            {{-- Email --}}
                            <div class="email-box has-animation" data-delay="150">
                                <input name="email"
                                       type="text"
                                       id="email"
                                       value="{{ old('email') }}"
                                       placeholder="Your Email"
                                       @class(['is-invalid' => $errors->has('email')])>
                                <label class="input_label"></label>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Message --}}
                            <div class="message-box has-animation" data-delay="150">
                                <textarea name="message"
                                          cols="40"
                                          rows="4"
                                          id="comments"
                                          placeholder="Message"
                                          @class(['is-invalid' => $errors->has('message')])>{{ old('message') }}</textarea>
                                <label class="input_label slow"></label>
                                @error('message')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Submit --}}
                            <div class="button-box has-animation" data-delay="100">
                                <div class="clapat-button-wrap parallax-wrap bigger">
                                    <div class="clapat-button parallax-element">
                                        <div class="button-border outline parallax-element-second">
                                            <input type="submit"
                                                   class="send_message"
                                                   id="submit"
                                                   value="Send">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert" id="form-alert"></div>
                        </form>
                    </div>

                </div>{{-- .vc_row --}}
            </div>{{-- .white-section-container --}}
        </div>{{-- .white-section-wrapper --}}
    </div>{{-- #main-page-content --}}
</div>{{-- #main-content --}}

@endsection


@push('scripts')
<script>
$(document).ready(function () {

    $('#cv-form').on('submit', function (e) {

        // ── Client-side validation ──────────────────────────
        let valid = true;

        if ($('#name').val().trim() === '') {
            $('#name').addClass('input-error');
            valid = false;
        } else {
            $('#name').removeClass('input-error');
        }

        if ($('#email').val().trim() === '') {
            $('#email').addClass('input-error');
            valid = false;
        } else {
            $('#email').removeClass('input-error');
        }

        if ($('#cv')[0].files.length === 0) {
            $('#cv').addClass('input-error');
            valid = false;
        } else {
            $('#cv').removeClass('input-error');
        }

        if (!valid) {
            e.preventDefault();
            $('#form-alert').html('<span style="color:red;">Please fill in all required fields.</span>');
            return;
        }

        // ── Disable button to prevent double-submit ─────────
        $('#submit').val('Sending...').prop('disabled', true);
    });

});
</script>
@endpush
