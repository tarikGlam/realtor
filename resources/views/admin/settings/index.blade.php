@extends('layouts.admin')

@section('title', 'Global Settings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Global Settings</h4>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <!-- Nav tabs -->
            <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#company" role="tab">
                        <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                        <span class="d-none d-sm-block">Company & Branding</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#contact" role="tab">
                        <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                        <span class="d-none d-sm-block">Contact & Social</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#seo" role="tab">
                        <span class="d-block d-sm-none"><i class="far fa-envelope"></i></span>
                        <span class="d-none d-sm-block">SEO</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#integrations" role="tab">
                        <span class="d-block d-sm-none"><i class="fas fa-cog"></i></span>
                        <span class="d-none d-sm-block">Integrations & Scripts</span>
                    </a>
                </li>
            </ul>

            <!-- Tab panes -->
            <form action="{{ route('settings.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="tab-content p-3 text-muted">
                    <!-- Company Tab -->
                    <div class="tab-pane active" id="company" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Company Name</label>
                                <input type="text" name="company[name]" class="form-control" value="{{ $settings['company']['name'] ?? '' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tagline</label>
                                <input type="text" name="company[tagline]" class="form-control" value="{{ $settings['company']['tagline'] ?? '' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Primary Logo</label>
                                <input type="file" name="branding[logo]" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg,image/*">
                                @if(isset($settings['branding']['logo']))
                                    <div class="mt-2"><img src="{{ asset('storage/'.$settings['branding']['logo']) }}" style="height:40px;"></div>
                                @endif
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Admin Panel Logo</label>
                                <input type="file" name="branding[admin_logo]" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg,image/*">
                                <small class="text-muted d-block mt-1">Shown in the admin sidebar. Falls back to the dummy SVG below.</small>
                                <div class="mt-2">
                                    <img src="{{ isset($settings['branding']['admin_logo']) ? asset('storage/'.$settings['branding']['admin_logo']) : asset('admin/dummy-logo.svg') }}" style="height:40px;" alt="Admin logo preview">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Favicon</label>
                                <input type="file" name="branding[favicon]" class="form-control" accept=".ico,.png,.svg,image/*">
                                @if(isset($settings['branding']['favicon']))
                                    <div class="mt-2"><img src="{{ asset('storage/'.$settings['branding']['favicon']) }}" style="height:32px;"></div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Contact Tab -->
                    <div class="tab-pane" id="contact" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Primary Email</label>
                                <input type="email" name="contact[email]" class="form-control" value="{{ $settings['contact']['email'] ?? '' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Primary Phone</label>
                                <input type="text" name="contact[phone]" class="form-control" value="{{ $settings['contact']['phone'] ?? '' }}">
                            </div>
                            <div class="col-12 mb-3">
                                <label>Head Office Address</label>
                                <textarea name="contact[address]" class="form-control" rows="3">{{ $settings['contact']['address'] ?? '' }}</textarea>
                            </div>
                            
                            <h5 class="mt-4">Social Links</h5>
                            <hr>
                            <div class="col-md-6 mb-3">
                                <label>Facebook URL</label>
                                <input type="url" name="social[facebook]" class="form-control" value="{{ $settings['social']['facebook'] ?? '' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Instagram URL</label>
                                <input type="url" name="social[instagram]" class="form-control" value="{{ $settings['social']['instagram'] ?? '' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>LinkedIn URL</label>
                                <input type="url" name="social[linkedin]" class="form-control" value="{{ $settings['social']['linkedin'] ?? '' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>YouTube URL</label>
                                <input type="url" name="social[youtube]" class="form-control" value="{{ $settings['social']['youtube'] ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <!-- SEO Tab -->
                    <div class="tab-pane" id="seo" role="tabpanel">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label>Global Meta Title Format</label>
                                <input type="text" name="seo[meta_title_format]" class="form-control" placeholder="%s - Company Name" value="{{ $settings['seo']['meta_title_format'] ?? '%s' }}">
                                <small class="text-muted">Use %s for the page title.</small>
                            </div>
                            <div class="col-12 mb-3">
                                <label>Default Meta Description</label>
                                <textarea name="seo[default_meta_description]" class="form-control" rows="3">{{ $settings['seo']['default_meta_description'] ?? '' }}</textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label>Default OG Image</label>
                                <input type="file" name="seo[default_og_image]" class="form-control">
                                @if(isset($settings['seo']['default_og_image']))
                                    <div class="mt-2"><img src="{{ asset('storage/'.$settings['seo']['default_og_image']) }}" style="height:60px;"></div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Integrations Tab -->
                    <div class="tab-pane" id="integrations" role="tabpanel">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label>Google Analytics Measurement ID (G-XXXXX)</label>
                                <input type="text" name="integrations[google_analytics]" class="form-control" value="{{ $settings['integrations']['google_analytics'] ?? '' }}">
                            </div>
                            <div class="col-12 mb-3">
                                <label>Google Tag Manager ID (GTM-XXXXX)</label>
                                <input type="text" name="integrations[gtm]" class="form-control" value="{{ $settings['integrations']['gtm'] ?? '' }}">
                            </div>
                            <div class="col-12 mb-3">
                                <label>Facebook Pixel ID</label>
                                <input type="text" name="integrations[facebook_pixel]" class="form-control" value="{{ $settings['integrations']['facebook_pixel'] ?? '' }}">
                            </div>
                            <div class="col-12 mb-3">
                                <label>Custom Header Scripts (e.g. Chatbots)</label>
                                <textarea name="scripts[header]" class="form-control" rows="5" placeholder="<script>...</script>">{{ $settings['scripts']['header'] ?? '' }}</textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label>Custom Footer Scripts</label>
                                <textarea name="scripts[footer]" class="form-control" rows="5" placeholder="<script>...</script>">{{ $settings['scripts']['footer'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
