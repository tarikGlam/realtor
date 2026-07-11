@extends('frontend.themes.default.layouts.master')

@section('title', $project->meta_title ?: $project->title . ' - ' . config('cms.company_name'))
@section('meta_description', $project->meta_description ?: config('cms.company_name') . ' - ' . $project->title)
@section('meta_keywords', $project->meta_keywords ?: $project->title . ', ' . config('cms.company_name') . ', ' . $project->location)
@section('og_image', $project->hero_image ? asset($project->hero_image) : ($project->featured_image ? asset($project->featured_image) : asset(config('cms.logo'))))
@section('canonical_url', url('/projects/' . $project->slug))

@push('scripts')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Residence",
  "name": "{{ $project->title }}",
  "description": "{{ $project->meta_description ?: strip_tags($project->details) }}",
  "url": "{{ url('/projects/' . $project->slug) }}",
  @if($project->featured_image)
  "image": "{{ asset($project->featured_image) }}",
  @endif
  "address": {
    "@@type": "PostalAddress",
    "streetAddress": "{{ $project->address }}",
    "addressLocality": "{{ $project->location }}"
  }
}
</script>
@endpush

@section('content')

    {{-- ==================== HERO TITLE ==================== --}}
    <div id="hero" class="has-image autoscroll">
        <div id="hero-styles">
            <div id="hero-caption" class="parallax-onscroll text-align-center">
                <div class="inner">
                    <h1 class="hero-title">{{ $project->title }}</h1>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== HERO BACKGROUND IMAGE ==================== --}}
    <div id="hero-image-wrapper">
        <div id="hero-background-layer" class="parallax-scroll-effect">
            @php
                $heroBg = $project->hero_image
                    ? asset($project->hero_image)
                    : ($project->featured_image
                        ? asset($project->featured_image)
                        : asset('frontend/images/placeholder.png'));
            @endphp
            <div id="hero-bg-image" style="background-image:url('{{ $heroBg }}')"></div>
        </div>
    </div>

    {{-- ==================== PHILOSOPHY / DETAILS ==================== --}}
@php
    $details = trim(strip_tags($project->details));
@endphp

@if (!empty($details))
    <div class="vc_row text-align-center row_padding_top row_padding_bottom dark-section small" data-bgcolor="#edecea">
        <h2 class="has-mask primary-color">Philosophy</h2>
        <p has-animation animated>{!! $project->details !!}</p>
    </div>
@endif

    {{-- ==================== FEATURED IMAGE + SPECIFICATIONS ==================== --}}
    <div class="vc_row">
        <div class="one_half">
            <div class="five_sixth">
                @if ($project->featured_image)
                    <img src="{{ asset($project->featured_image) }}" alt="{{ $project->title }}" loading="lazy" width="800" height="600">
                @endif
            </div>
        </div>
        <div class="one_half last">
            <div class="five_sixth row_padding_top">
                <h3 class="has-mask primary-color">Specifications</h3>

                @if ($project->specifications->count() > 0)
                    @foreach ($project->specifications as $spec)
                        <p class="has-animation">{{ $spec->name }} - {{ $spec->value }}</p>
                        <hr class="white-line has-animation">
                    @endforeach
                @else
                    @if ($project->address)
                        <p class="has-animation">Address - {{ $project->address }}</p>
                        <hr class="white-line has-animation">
                    @endif

                    @if ($project->land_area)
                        <p class="has-animation">Land Area - {{ $project->land_area }}</p>
                        <hr class="white-line has-animation">
                    @endif

                    @if ($project->building_height)
                        <p class="has-animation">Building Height - {{ $project->building_height }}</p>
                        <hr class="white-line has-animation">
                    @endif

                    @if ($project->number_of_units)
                        <p class="has-animation">Number of Units - {{ $project->number_of_units }}</p>
                        <hr class="white-line has-animation">
                    @endif

                    @if ($project->unit_per_floor)
                        <p class="has-animation">Unit per Floor - {{ $project->unit_per_floor }}</p>
                        <hr class="white-line has-animation">
                    @endif

                    @if ($project->bedroom_option)
                        <p class="has-animation">Bedroom Option - {{ $project->bedroom_option }}</p>
                        <hr class="white-line has-animation">
                    @endif

                    @if ($project->elevator)
                        <p class="has-animation">Elevator - {{ $project->elevator }}</p>
                        <hr class="white-line has-animation">
                    @endif

                    @if ($project->stair)
                        <p class="has-animation">Stair - {{ $project->stair }}</p>
                        <hr class="white-line has-animation">
                    @endif

                    @if ($project->consultant)
                        <p class="has-animation">Design Consultant - {{ $project->consultant }}</p>
                        <hr class="white-line has-animation">
                    @endif

                    @if ($project->features)
                        <p class="has-animation">{{ $project->features }}</p>
                        <hr class="white-line has-animation">
                    @endif
                @endif
            </div>
        </div>
    </div>

    {{-- ==================== AMENITIES ==================== --}}
    @if ($project->amenities->count() > 0)
        <div class="vc_row text-align-center row_padding_top row_padding_bottom dark-section small"
            style="overflow-x:hidden;" data-bgcolor="#edecea">
            <h3 class="has-mask primary-color">Amenities</h3>
            <div class="">
                @foreach ($project->amenities as $amenity)
                    <div class="amenity">
                        @if ($amenity->icon)
                            <img src="{{ asset($amenity->icon) }}" alt="{{ $amenity->title }}" loading="lazy" width="50" height="50">
                        @endif
                        <h6 class="primary-color">{{ $amenity->title }}</h6>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ==================== APPROVALS ==================== --}}
    @if ($project->approvals->count() > 0)
        <div class="vc_row text-align-center row_padding_top row_padding_bottom dark-section small"
            style="overflow-x:hidden;" data-bgcolor="#fff">
            <h3 class="has-mask primary-color">Approvals</h3>
            <div class="">
                @foreach ($project->approvals as $approval)
                    <div class="amenity" style="margin: 10px 20px;">
                        @if ($approval->logo)
                            <img src="{{ asset($approval->logo) }}" alt="{{ $approval->name }}" loading="lazy" style="max-width:80px; height:auto; margin-bottom:10px;">
                        @endif
                        <h6 class="primary-color" style="font-size: 14px;">{{ $approval->name }}</h6>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ==================== NEARBY PLACES ==================== --}}
    @if ($project->nearbyPlaces->count() > 0)
        <div class="vc_row text-align-center row_padding_top row_padding_bottom dark-section small"
            style="overflow-x:hidden;" data-bgcolor="#edecea">
            <h3 class="has-mask primary-color">Nearby Places</h3>
            <div class="five_sixth" style="margin: 0 auto; text-align: left; max-width: 600px;">
                @foreach ($project->nearbyPlaces as $place)
                    <div style="display:flex; justify-content:space-between; margin-bottom: 10px; border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom:10px;">
                        <div>
                            <strong style="color:var(--primary-color);">{{ $place->type }}</strong><br>
                            <span>{{ $place->name }}</span>
                        </div>
                        <div style="text-align:right;">
                            <strong>{{ $place->distance }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ==================== PROGRESS UPDATES ==================== --}}
    @if ($project->progressUpdates->count() > 0)
        <div class="vc_row text-align-center row_padding_top row_padding_bottom dark-section small"
            style="overflow-x:hidden;" data-bgcolor="#fff">
            <h3 class="has-mask primary-color">Progress Updates</h3>
            <div class="five_sixth" style="margin: 0 auto; text-align: left; max-width: 800px;">
                @foreach ($project->progressUpdates as $update)
                    <div style="margin-bottom: 30px; padding: 20px; background: #f9f9f9; border-radius: 8px;">
                        <h5 style="margin-bottom: 5px;">{{ $update->title }}</h5>
                        <small style="color: #666; display: block; margin-bottom: 10px;">
                            <i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($update->date)->format('F j, Y') }}
                        </small>
                        @if ($update->description)
                            <p style="margin-bottom: 15px;">{{ $update->description }}</p>
                        @endif
                        @if ($update->image)
                            <img src="{{ asset($update->image) }}" alt="{{ $update->title }}" loading="lazy" style="max-width:100%; border-radius:4px; margin-top:10px;">
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ==================== CURRENT IMAGES GALLERY ==================== --}}
    @if ($project->currentImages->count() > 0)
        <div id="gallery-section" data-bgcolor="#fff">
            <div id="gallery-page-content">
                <div class="vc_row text-align-center row_padding_top" data-bgcolor="#fff">
                    {{-- <h3 class="has-mask primary-color">Current Images</h3> --}}
                </div>
                <div class="vc_row full has-animation" data-delay="100">
                    <div class="five-col-grid">
                        @foreach ($project->currentImages as $img)
                            @php $imgUrl = asset($img->path); @endphp
                            <div class="five-col-item">
                                <a class="image-link" href="{{ $imgUrl }}">
                                    <img src="{{ $imgUrl }}" alt="{{ $project->title }}" loading="lazy" width="300" height="300" />
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== PROMO IMAGES ==================== --}}
    @if ($project->promoImages->count() > 0)
        <div id="promo-section" data-bgcolor="#fff">
            <div id="gallery-page-content">
                <div class="vc_row text-align-center row_padding_top" data-bgcolor="#fff">
                    {{-- <h3 class="has-mask primary-color">Promo Images</h3> --}}
                </div>
                <div class="vc_row full has-animation" data-delay="100">
                    <div class="five-col-grid">
                        @foreach ($project->promoImages as $img)
                            @php $imgUrl = asset($img->path); @endphp
                            <div class="five-col-item">
                                <a class="image-link" href="{{ $imgUrl }}">
                                    <img src="{{ $imgUrl }}" alt="{{ $project->title }}" loading="lazy" width="300" height="300" />
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .five-col-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 4px;
            width: 100%;
        }

        .five-col-item {
            position: relative;
            overflow: hidden;
            aspect-ratio: 1 / 1;
        }

        .five-col-item a {
            display: block;
            width: 100%;
            height: 100%;
        }

        .five-col-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }

        .five-col-item:hover img {
            transform: scale(1.06);
        }

        @media (max-width: 768px) {
            .five-col-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 480px) {
            .five-col-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>

    {{-- ==================== FLOOR PLAN & DOWNLOADS ==================== --}}
    @if ($project->floor_plan || $project->features)
        <div class="vc_row text-align-center row_padding_top row_padding_bottom dark-section small" data-bgcolor="#edecea">
            <h3 class="has-mask primary-color">Downloads</h3>
            <div class="project-downloads-wrap">
                @if ($project->floor_plan)
                    <a href="{{ asset($project->floor_plan) }}" target="_blank" class="project-download-btn">
                        <i class="fa fa-file-pdf-o"></i>
                        <span>Floor Plan</span>
                    </a>
                @endif
                @if ($project->features)
                    <a href="{{ asset($project->features) }}" target="_blank" class="project-download-btn">
                        <i class="fa fa-file-pdf-o"></i>
                        <span>Features</span>
                    </a>
                @endif
            </div>
        </div>
    @endif

    {{-- ==================== GET IN TOUCH ==================== --}}
    <div id="contact-section" data-bgcolor="#fff">
        <div id="contact-page-content">
            <div class="vc_row row_padding_top row_padding_bottom text-align-center dark-section" data-bgcolor="#111">
                <h5 class="has-mask secondary-color secondary-font">Get in Touch</h5>
                <hr>
                <div id="contact-formular">
                    <div id="message"></div>
                    <form method="post" action="{{ route('contact.send') }}" name="contactform" id="contact-form">
                        @csrf
                        <input type="hidden" name="project_id" value="{{ $project->id }}">
                        <div class="name-box has-animation" data-delay="100">
                            <input name="name" type="text" id="name" size="30" value=""
                                placeholder="What's Your Name">
                            <label class="input_label"></label>
                        </div>
                        <div class="phone-box has-animation" data-delay="100">
                            <input name="phone" type="text" id="phone" size="30" value=""
                                placeholder="Your phone">
                            <label class="input_label"></label>
                        </div>
                        <div class="email-box has-animation" data-delay="150">
                            <input name="email" type="text" id="email" size="30" value=""
                                placeholder="Your Email">
                            <label class="input_label"></label>
                        </div>
                        <div class="message-box has-animation" data-delay="150">
                            <textarea name="message" cols="40" rows="4" id="comments"
                                placeholder="How can we help you?"></textarea>
                            <label class="input_label slow"></label>
                        </div>
                        <input type="hidden" name="project_name" value="{{ $project->title }}">
                        <div class="button-box has-animation" data-delay="100">
                            <div class="clapat-button-wrap parallax-wrap bigger">
                                <div class="clapat-button parallax-element">
                                    <div class="button-border outline parallax-element-second">
                                        <input type="submit" class="send_message" id="submit" value="Submit" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== DOWNLOAD BUTTONS STYLE ==================== --}}
    <style>
        .project-downloads-wrap {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-top: 1.5rem;
        }

        .project-download-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: #008140;
            color: #fff;
            padding: 0.75rem 1.75rem;
            border-radius: 4px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            letter-spacing: 0.04em;
            transition: background 0.2s, transform 0.2s;
        }

        .project-download-btn:hover {
            background: #005a2d;
            color: #fff;
            transform: translateY(-2px);
        }

        .project-download-btn i {
            font-size: 1.1rem;
        }
    </style>

@endsection

@push('scripts')
    <script src="{{ asset('frontend/js/jquery.magnific-popup.min.js') }}"></script>
    <script>
        // ── Image popups — current gallery ─────────────────────────────────────────
        $('#justified-grid .image-link').magnificPopup({
            type: 'image',
            gallery: { enabled: true },
            mainClass: 'mfp-fade',
            removalDelay: 160,
        });

        // ── Image popups — promo gallery ───────────────────────────────────────────
        $('#promo-justified-grid .image-link').magnificPopup({
            type: 'image',
            gallery: { enabled: true },
            mainClass: 'mfp-fade',
            removalDelay: 160,
        });

        // ── Video popup ────────────────────────────────────────────────────────────
        $('.popup-youtube').magnificPopup({
            disableOn: 700,
            type: 'iframe',
            mainClass: 'mfp-fade',
            removalDelay: 160,
            preloader: false,
            fixedContentPos: false
        });

        // ── Contact form AJAX ──────────────────────────────────────────────────────
        "use strict";
        $('#contact-form').on('submit', function(e) {
            e.preventDefault();
            var $form = $(this);
            var data = $form.serialize();
            var route = "{{ route('contact.send') }}";

            $('#submit').val('Sending...');

            $.ajax({
                url: route,
                type: "POST",
                data: data,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#message').html(
                        '<p style="color:#10b981;margin-bottom:1rem;font-size:1rem;">' +
                        'Thanks for your email. We shall get back to you shortly.' +
                        '</p>'
                    );
                    $form[0].reset();
                    $('#submit').val('Submit');
                    setTimeout(function() {
                        $('#message').html('');
                    }, 5000);
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    $('#message').html(
                        '<p style="color:#ef4444;margin-bottom:1rem;font-size:1rem;">' +
                        'Something went wrong. Please try again.' +
                        '</p>'
                    );
                    $('#submit').val('Submit');
                }
            });
        });
    </script>
@endpush
