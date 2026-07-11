@extends('frontend.themes.default.layouts.master')

@section('title', $page->meta_title ?? $page->title)
@section('meta_description', $page->meta_description)
@if($page->og_image)
@section('og_image', asset($page->og_image))
@endif

@section('content')

@if(!$page->is_home)
<!-- Page Header -->
<section class="page-header" style="background: url('{{ $page->featured_image ? asset($page->featured_image) : asset('frontend/images/page-bg.jpg') }}') center/cover; padding: 120px 0 60px; position: relative;">
    <div style="position: absolute; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.6);"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row text-center text-white">
            <div class="col-12">
                <h1 class="display-4 fw-bold" style="font-family: 'Playfair Display', serif;">{{ $page->title }}</h1>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Page Content -->
@if($page->blocks && $page->blocks->count() > 0)
    @foreach($page->blocks as $block)
        @php
           $blockView = theme_view_path('blocks.' . \Illuminate\Support\Str::kebab($block->type));
        @endphp
        @includeIf($blockView, [
            'block' => $block,
            'content' => $block->content ?? [],
            'settings' => $block->settings ?? [],
        ])
    @endforeach
@else
    <section class="page-content py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="content-wrapper" style="font-family: 'Inter', sans-serif; line-height: 1.8; color: #4b5563;">
                        {!! $page->content !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@endsection
