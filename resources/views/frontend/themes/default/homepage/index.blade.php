@extends('frontend.themes.default.layouts.master')
@section('content')
    <div id="content-scroll">
        @include('frontend.themes.default.homepage.partials.hero-section')

        {{-- ==================== GALLERY SCROLL STRIP ==================== --}}
        @include('frontend.themes.default.homepage.partials.gallery-section')

        {{-- ==================== PROJECTS GRID ==================== --}}
        @include('frontend.themes.default.homepage.partials.project-section')

    </div>
@endsection
