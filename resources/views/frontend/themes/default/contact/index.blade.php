@extends('frontend.themes.default.layouts.master')

@section('title', 'Contact Us - {{ config('cms.company_name') }}')

@section('content')

    {{-- ==================== HERO ==================== --}}
    <div id="hero">
        <div id="hero-styles">
            <div id="hero-caption" class="parallax-onscroll text-align-center"
                 style="background-image: url('{{ asset('frontend/images/bg/1650955033.jpg') }}'); background-size: cover;">
                <div class="inner">
                    <h1 class="hero-title">Contact Us</h1>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== MAIN CONTENT ==================== --}}
    <div id="main-content">
        <div id="main-page-content">

            {{-- ==================== CONTACT INFO CARDS ==================== --}}
            <div class="white-section-wrapper">
                <div class="white-section-container">
                    <div class="vc_row row_padding_top row_padding_bottom white-section text-align-center small change-header-color"
                         data-bgcolor="#fff">

                        {{-- Email --}}
                        <div class="one_third has-animation" data-delay="100">
                            <div class="clapat-icon">
                                <i class="fa fa-paper-plane fa-2x" aria-hidden="true"></i>
                            </div>
                            <h5 class="secondary-font">
                                <a href="mailto:info@{{ config('cms.company_name') }}.com.bd" class="link">
                                    <span>info@{{ config('cms.company_name') }}.com.bd</span>
                                </a>
                            </h5>
                            <p>Email</p>
                        </div>

                        {{-- Address --}}
                        <div class="one_third has-animation" data-delay="200">
                            <div class="clapat-icon">
                                <i class="fa fa-map-marker fa-2x" aria-hidden="true"></i>
                            </div>
                            <h5 class="secondary-font">
                                Atlas Rangs Plaza, 07 Sk. Mujib Road, Agrabad C/A, Chattogram
                            </h5>
                            <p>Address</p>
                        </div>

                        {{-- Phone --}}
                        <div class="one_third last has-animation" data-delay="300">
                            <div class="clapat-icon">
                                <i class="fa fa-phone fa-2x" aria-hidden="true"></i>
                            </div>
                            <h5 class="secondary-font">09617124124</h5>
                            <p>Phone</p>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ==================== MAP ==================== --}}
            <div class="vc_row">
                <div class="half-dark-section-wrapper section-wrapper first">
                    <div class="row-half-color first half-dark-section" data-bgcolor="#fff"></div>
                </div>
                <div class="half-white-section-wrapper section-wrapper second">
                    <div class="row-half-color second half-white-section change-header-color"
                         data-bgcolor="#202020"></div>
                </div>
                <div id="map_canvas">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2671.9937913388876!2d91.80945910925033!3d22.322956879585444!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30acdf3550aecf19%3A0xe2c1b83d1f248272!2sAtlas%20Rangs%20Plaza%20(RFPL).!5e1!3m2!1sen!2sbd!4v1776218378934!5m2!1sen!2sbd"
                        width="100%"
                        height="450"
                        style="border:0; display:block;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            {{-- ==================== GET IN TOUCH FORM ==================== --}}
            <div class="vc_row row_padding_top text-align-center">

                <h5 class="has-mask primary-color secondary-font">
                    <span><h2 style="color: #fff !important;opacity:100%">Get In Touch</h2></span>
                </h5>
                <hr>

                <div id="contact-formular">
                    <div id="message"></div>

                    <form method="post" action="{{ route('contact.send') }}"
                          name="contactform" id="contact-form">
                        @csrf

                        <div class="name-box has-animation" data-delay="100">
                            <input name="name" type="text" id="name" size="30"
                                   value="" placeholder="What's Your Name">
                            <label class="input_label"></label>
                        </div>

                        <div class="phone-box has-animation" data-delay="100">
                            <input name="phone" type="text" id="phone" size="30"
                                   value="" placeholder="Your phone">
                            <label class="input_label"></label>
                        </div>

                        <div class="email-box has-animation" data-delay="150">
                            <input name="email" type="text" id="email" size="30"
                                   value="" placeholder="Your Email">
                            <label class="input_label"></label>
                        </div>

                        <div class="message-box has-animation" data-delay="150">
                            <textarea name="message" cols="40" rows="4" id="comments"
                                      placeholder="How can we help you?"></textarea>
                            <label class="input_label slow"></label>
                        </div>

                        <div class="button-box has-animation" data-delay="100">
                            <div class="clapat-button-wrap parallax-wrap bigger">
                                <div class="clapat-button parallax-element">
                                    <div class="button-border outline parallax-element-second">
                                        <input type="submit" class="send_message"
                                               id="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert" id="contact-alert"></div>
                    </form>
                </div>

            </div>
            {{-- End form --}}

        </div>
    </div>

@endsection

@push('scripts')
<script>
    "use strict";

    // ── Contact form AJAX ──────────────────────────────────────────────────────
    $('#contact-form').on('submit', function (e) {
        e.preventDefault();

        var data  = $(this).serialize();
        var route = "{{ route('contact.send') }}";

        $('#submit').val('Sending...');

        $.ajax({
            url    : route,
            type   : "POST",
            data   : data,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (response) {
                $('#message').html(
                    '<p style="color:#10b981; margin-bottom:1rem; font-size:1rem;">' +
                    'Thanks for your email. We shall get back to you shortly.' +
                    '</p>'
                );
                $('#contact-form input[type="text"], #contact-form textarea').val('');
                $('#submit').val('Submit');
                setTimeout(function () { $('#message').html(''); }, 5000);
            },
            error: function (xhr) {
                $('#message').html(
                    '<p style="color:#ef4444; margin-bottom:1rem; font-size:1rem;">' +
                    'Something went wrong. Please try again.' +
                    '</p>'
                );
                $('#submit').val('Submit');
            }
        });
    });
</script>
@endpush
