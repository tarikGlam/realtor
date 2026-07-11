@extends('admin.layouts.master')

@section('title', 'Global Settings')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box mb-3 d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18">Global Settings</h4>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('settings.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">

            {{-- LEFT: Settings Panels --}}
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 80px;">
                    <div class="card-header">
                        <h6 class="my-2 fw-semibold text-muted text-uppercase" style="font-size:0.75rem; letter-spacing:0.05em;">Settings</h6>
                    </div>
                    <div class="card-body p-0">
                        <nav class="settings-nav">
                            <a class="settings-nav-item active" href="#" data-target="section-company">
                                <span class="settings-nav-icon"><x-tabler-building /></span>
                                <span>Company &amp; Branding</span>
                            </a>
                            <a class="settings-nav-item" href="#" data-target="section-contact">
                                <span class="settings-nav-icon"><x-tabler-phone /></span>
                                <span>Contact Details</span>
                            </a>
                            <a class="settings-nav-item" href="#" data-target="section-social">
                                <span class="settings-nav-icon"><x-tabler-share /></span>
                                <span>Social Links</span>
                            </a>
                            <a class="settings-nav-item" href="#" data-target="section-seo">
                                <span class="settings-nav-icon"><x-tabler-search /></span>
                                <span>SEO</span>
                            </a>
                            <a class="settings-nav-item" href="#" data-target="section-integrations">
                                <span class="settings-nav-icon"><x-tabler-code /></span>
                                <span>Integrations &amp; Scripts</span>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>{{-- /col-lg-4 --}}
            

            {{-- RIGHT: Tab Navigation --}}
            <div class="col-lg-8">

                {{-- Company & Branding --}}
                <div class="card settings-panel" id="section-company">
                    <div class="card-header d-flex align-items-center gap-2">
                        <x-tabler-building class="text-primary" />
                        <h5 class="mb-0">Company &amp; Branding</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Company Name</label>
                                <input type="text" name="company[name]" class="form-control" value="{{ $settings['company']['name'] ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tagline</label>
                                <input type="text" name="company[tagline]" class="form-control" value="{{ $settings['company']['tagline'] ?? '' }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Primary Logo</label>
                                <input type="file" name="branding[logo]" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg,image/*">
                                @if(isset($settings['branding']['logo']))
                                    <div class="mt-2 p-2 border rounded bg-light text-center">
                                        <img src="{{ asset('storage/'.$settings['branding']['logo']) }}" style="height:36px;" alt="Logo">
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Admin Panel Logo</label>
                                <input type="file" name="branding[admin_logo]" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg,image/*">
                                <div class="mt-2 p-2 border rounded bg-light text-center">
                                    <img src="{{ isset($settings['branding']['admin_logo']) ? asset('storage/'.$settings['branding']['admin_logo']) : asset('admin/dummy-logo.svg') }}" style="height:36px;" alt="Admin logo">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Favicon</label>
                                <input type="file" name="branding[favicon]" class="form-control" accept=".ico,.png,.svg,image/*">
                                @if(isset($settings['branding']['favicon']))
                                    <div class="mt-2 p-2 border rounded bg-light text-center">
                                        <img src="{{ asset('storage/'.$settings['branding']['favicon']) }}" style="height:32px;" alt="Favicon">
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-12">
                                <div class="form-check form-switch mt-3">
                                    <input class="form-check-input" type="checkbox" id="rtlToggle" name="branding[rtl]" value="1" {{ isset($settings['branding']['rtl']) && $settings['branding']['rtl'] == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="rtlToggle">{{ __('Enable RTL (Right-to-Left) Layout') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Contact --}}
                <div class="card settings-panel d-none" id="section-contact">
                    <div class="card-header d-flex align-items-center gap-2">
                        <x-tabler-phone class="text-primary" />
                        <h5 class="mb-0">Contact Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Primary Email</label>
                                <input type="email" name="contact[email]" class="form-control" value="{{ $settings['contact']['email'] ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Primary Phone</label>
                                <input type="text" name="contact[phone]" class="form-control" value="{{ $settings['contact']['phone'] ?? '' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Head Office Address</label>
                                <textarea name="contact[address]" class="form-control" rows="3">{{ $settings['contact']['address'] ?? '' }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><x-tabler-brand-whatsapp class="me-1 text-success" /> {{ __('WhatsApp Number') }}</label>
                                <input type="text" name="contact[whatsapp]" class="form-control" value="{{ $settings['contact']['whatsapp'] ?? '' }}" placeholder="{{ __('e.g. +1234567890') }}">
                            </div>
                            
                            <div class="col-12 mt-4">
                                <hr>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0 fw-bold">{{ __('Branch Offices') }}</h6>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="addBranchBtn">
                                        <x-tabler-plus class="me-1"/> {{ __('Add Branch') }}
                                    </button>
                                </div>
                                <div id="branchesContainer">
                                    @php
                                        $branches = isset($settings['contact']['branches']) ? json_decode($settings['contact']['branches'], true) : [];
                                    @endphp
                                    @if(is_array($branches) && count($branches) > 0)
                                        @foreach($branches as $index => $branch)
                                            <div class="branch-item card border shadow-sm mb-3">
                                                <div class="card-body p-3">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span class="fw-semibold">{{ __('Branch') }} #<span class="branch-index">{{ $index + 1 }}</span></span>
                                                        <button type="button" class="btn btn-sm btn-danger remove-branch-btn"><x-tabler-trash/></button>
                                                    </div>
                                                    <div class="row g-2">
                                                        <div class="col-md-6">
                                                            <input type="text" name="contact[branches][{{ $index }}][title]" class="form-control form-control-sm" placeholder="{{ __('Branch Title (e.g. Dubai Office)') }}" value="{{ $branch['title'] ?? '' }}">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <input type="text" name="contact[branches][{{ $index }}][phone]" class="form-control form-control-sm" placeholder="{{ __('Phone Number') }}" value="{{ $branch['phone'] ?? '' }}">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <input type="email" name="contact[branches][{{ $index }}][email]" class="form-control form-control-sm" placeholder="{{ __('Email Address') }}" value="{{ $branch['email'] ?? '' }}">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <textarea name="contact[branches][{{ $index }}][address]" class="form-control form-control-sm" rows="2" placeholder="{{ __('Full Address') }}">{{ $branch['address'] ?? '' }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <!-- Empty state -> handled by JS if needed -->
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Social --}}
                <div class="card settings-panel d-none" id="section-social">
                    <div class="card-header d-flex align-items-center gap-2">
                        <x-tabler-share class="text-primary" />
                        <h5 class="mb-0">Social Links</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><x-tabler-brand-facebook class="me-1 text-primary" /> {{ __('Facebook URL') }}</label>
                                <input type="url" name="social[facebook]" class="form-control" value="{{ $settings['social']['facebook'] ?? '' }}" placeholder="https://facebook.com/...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><x-tabler-brand-instagram class="me-1 text-danger" /> {{ __('Instagram URL') }}</label>
                                <input type="url" name="social[instagram]" class="form-control" value="{{ $settings['social']['instagram'] ?? '' }}" placeholder="https://instagram.com/...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><x-tabler-brand-linkedin class="me-1 text-info" /> {{ __('LinkedIn URL') }}</label>
                                <input type="url" name="social[linkedin]" class="form-control" value="{{ $settings['social']['linkedin'] ?? '' }}" placeholder="https://linkedin.com/...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><x-tabler-brand-youtube class="me-1 text-danger" /> {{ __('YouTube URL') }}</label>
                                <input type="url" name="social[youtube]" class="form-control" value="{{ $settings['social']['youtube'] ?? '' }}" placeholder="https://youtube.com/...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><x-tabler-brand-x class="me-1" /> {{ __('X (Twitter) URL') }}</label>
                                <input type="url" name="social[x_twitter]" class="form-control" value="{{ $settings['social']['x_twitter'] ?? '' }}" placeholder="https://x.com/...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><x-tabler-brand-tiktok class="me-1" style="color: #000;" /> {{ __('TikTok URL') }}</label>
                                <input type="url" name="social[tiktok]" class="form-control" value="{{ $settings['social']['tiktok'] ?? '' }}" placeholder="https://tiktok.com/...">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SEO --}}
                <div class="card settings-panel d-none" id="section-seo">
                    <div class="card-header d-flex align-items-center gap-2">
                        <x-tabler-search class="text-primary" />
                        <h5 class="mb-0">SEO</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Global Meta Title Format</label>
                                <input type="text" name="seo[meta_title_format]" class="form-control" placeholder="%s - Company Name" value="{{ $settings['seo']['meta_title_format'] ?? '%s' }}">
                                <div class="form-text">Use <code>%s</code> as a placeholder for the page title.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Default Meta Description</label>
                                <textarea name="seo[default_meta_description]" class="form-control" rows="3">{{ $settings['seo']['default_meta_description'] ?? '' }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Default OG Image</label>
                                <input type="file" name="seo[default_og_image]" class="form-control">
                                @if(isset($settings['seo']['default_og_image']))
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/'.$settings['seo']['default_og_image']) }}" style="height:60px;" class="rounded border">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Integrations & Scripts --}}
                <div class="card settings-panel d-none" id="section-integrations">
                    <div class="card-header d-flex align-items-center gap-2">
                        <x-tabler-code class="text-primary" />
                        <h5 class="mb-0">Integrations &amp; Scripts</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Google Analytics ID</label>
                                <input type="text" name="integrations[google_analytics]" class="form-control" placeholder="G-XXXXXXXXXX" value="{{ $settings['integrations']['google_analytics'] ?? '' }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Google Tag Manager ID</label>
                                <input type="text" name="integrations[gtm]" class="form-control" placeholder="GTM-XXXXXXX" value="{{ $settings['integrations']['gtm'] ?? '' }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Facebook Pixel ID</label>
                                <input type="text" name="integrations[facebook_pixel]" class="form-control" placeholder="XXXXXXXXXX" value="{{ $settings['integrations']['facebook_pixel'] ?? '' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Custom Header Scripts</label>
                                <textarea name="scripts[header]" class="form-control font-monospace" rows="5" placeholder="<script>...</script>">{{ $settings['scripts']['header'] ?? '' }}</textarea>
                                <div class="form-text">Injected inside <code>&lt;head&gt;</code> — e.g. chatbots, heatmaps.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Custom Footer Scripts</label>
                                <textarea name="scripts[footer]" class="form-control font-monospace" rows="5" placeholder="<script>...</script>">{{ $settings['scripts']['footer'] ?? '' }}</textarea>
                                <div class="form-text">Injected before <code>&lt;/body&gt;</code>.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end my-3">
                    <button type="submit" class="btn btn-primary px-5">
                        <x-tabler-device-floppy class="me-2" /> Save Settings
                    </button>
                </div>

            </div>{{-- /col-lg-8 --}}

        </div>
    </form>

<style>
.settings-nav { display: flex; flex-direction: column; }
.settings-nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 20px;
    color: #6c757d;
    text-decoration: none;
    font-size: 0.9rem;
    border-left: 3px solid transparent;
    transition: all 0.2s ease;
}
.settings-nav-item:hover { background-color: #f8f9fa; color: #3b5de7; }
.settings-nav-item.active {
    background-color: #eef1fd;
    color: #3b5de7;
    border-left-color: #3b5de7;
    font-weight: 600;
}
.settings-nav-icon { width: 24px; text-align: center; flex-shrink: 0; }
.settings-panel { animation: fadeIn 0.18s ease; }
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navItems = document.querySelectorAll('.settings-nav-item');
    const panels   = document.querySelectorAll('.settings-panel');

    navItems.forEach(function (item) {
        item.addEventListener('click', function (e) {
            e.preventDefault();
            var targetId = this.getAttribute('data-target');

            // Toggle active nav
            navItems.forEach(function (n) { n.classList.remove('active'); });
            this.classList.add('active');

            // Show only the matching panel
            panels.forEach(function (panel) {
                panel.classList.toggle('d-none', panel.id !== targetId);
            });
        });
    });

    // Branches Repeater Logic
    const branchesContainer = document.getElementById('branchesContainer');
    const addBranchBtn = document.getElementById('addBranchBtn');
    
    addBranchBtn.addEventListener('click', function() {
        const index = branchesContainer.querySelectorAll('.branch-item').length;
        const html = `
            <div class="branch-item card border shadow-sm mb-3">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold">{{ __('Branch') }} #<span class="branch-index">${index + 1}</span></span>
                        <button type="button" class="btn btn-sm btn-danger remove-branch-btn"><x-tabler-trash/></button>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input type="text" name="contact[branches][${index}][title]" class="form-control form-control-sm" placeholder="{{ __('Branch Title (e.g. Dubai Office)') }}" value="">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="contact[branches][${index}][phone]" class="form-control form-control-sm" placeholder="{{ __('Phone Number') }}" value="">
                        </div>
                        <div class="col-md-12">
                            <input type="email" name="contact[branches][${index}][email]" class="form-control form-control-sm" placeholder="{{ __('Email Address') }}" value="">
                        </div>
                        <div class="col-md-12">
                            <textarea name="contact[branches][${index}][address]" class="form-control form-control-sm" rows="2" placeholder="{{ __('Full Address') }}"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        `;
        branchesContainer.insertAdjacentHTML('beforeend', html);
        updateBranchIndices();
    });

    branchesContainer.addEventListener('click', function(e) {
        if(e.target.closest('.remove-branch-btn')) {
            e.target.closest('.branch-item').remove();
            updateBranchIndices();
        }
    });

    function updateBranchIndices() {
        branchesContainer.querySelectorAll('.branch-item').forEach((item, idx) => {
            item.querySelector('.branch-index').textContent = idx + 1;
            item.querySelectorAll('input, textarea').forEach(input => {
                input.name = input.name.replace(/\[\d+\]/, `[${idx}]`);
            });
        });
    }
});
</script>
@endsection
