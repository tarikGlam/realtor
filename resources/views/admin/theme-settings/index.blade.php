@extends('admin.layouts.master')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 style="font-family: 'Playfair Display', serif; font-weight: 800; color: #0f3a5e;">
                <i class="fas fa-paint-brush"></i> Theme Settings
            </h2>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('theme-settings.update') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Active Theme</label>
                        <select name="active_theme" class="form-select @error('active_theme') is-invalid @enderror" required>
                            <option value="default" {{ old('active_theme', $setting->active_theme) == 'default' ? 'selected' : '' }}>Default Theme</option>
                        </select>
                        @error('active_theme')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Font Family</label>
                        <input type="text" name="font_family" class="form-control @error('font_family') is-invalid @enderror" value="{{ old('font_family', $setting->font_family ?? 'Inter') }}" required>
                        @error('font_family')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Primary Color</label>
                        <input type="color" name="primary_color" class="form-control form-control-color w-100 @error('primary_color') is-invalid @enderror" value="{{ old('primary_color', $setting->primary_color ?? '#b78b38') }}" required>
                        @error('primary_color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Secondary Color</label>
                        <input type="color" name="secondary_color" class="form-control form-control-color w-100 @error('secondary_color') is-invalid @enderror" value="{{ old('secondary_color', $setting->secondary_color ?? '#111827') }}" required>
                        @error('secondary_color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Accent Color</label>
                        <input type="color" name="accent_color" class="form-control form-control-color w-100 @error('accent_color') is-invalid @enderror" value="{{ old('accent_color', $setting->accent_color ?? '#f5f0e8') }}" required>
                        @error('accent_color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Button Radius</label>
                        <input type="text" name="button_radius" class="form-control @error('button_radius') is-invalid @enderror" value="{{ old('button_radius', $setting->button_radius ?? '6px') }}" required>
                        <small class="text-muted">Example: 6px, 50%, 0</small>
                        @error('button_radius')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Header Style</label>
                        <select name="header_style" class="form-select @error('header_style') is-invalid @enderror">
                            <option value="">Default</option>
                            <option value="transparent" {{ old('header_style', $setting->header_style) == 'transparent' ? 'selected' : '' }}>Transparent</option>
                            <option value="solid" {{ old('header_style', $setting->header_style) == 'solid' ? 'selected' : '' }}>Solid</option>
                        </select>
                        @error('header_style')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save"></i> Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
