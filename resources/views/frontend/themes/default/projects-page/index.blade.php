@extends('frontend.themes.default.layouts.master')

@section('content')

    {{-- ==================== HERO ==================== --}}
    <div id="hero">
        <div id="hero-styles">
            <div id="hero-caption" class="parallax-onscroll text-align-center">
                <video autoplay muted loop poster="{{ asset('images/placeholder.png') }}"
                    style="min-width:100%;min-height:60%;width:auto;height:auto;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);">
                    <source src="{{ asset('frontend/images/bg/1634980866.mp4') }}" type="video/mp4">
                </video>
                <div class="inner">
                    <h1 class="hero-title">Our projects</h1>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== MAIN CONTENT ==================== --}}
    <div id="main-content" class="row_padding_top">
        <div id="main-page-content">
            <div class="dark-section-wrapper">
                <div class="dark-section-container">

                    {{-- ==================== FILTER BAR ==================== --}}
                    <div class="project-filter vc_row text-align-center row_padding_bottom">
                        <div class="filters"><span>Filter Projects</span>

                            {{-- Status --}}
                            <div id="status" class="custom-select">
                                <select name="status" title="Select Status" id="statusSelect">
                                    <option value="">Status</option>
                                    <option value="ongoing"  {{ request('status') === 'ongoing'   ? 'selected' : '' }}>Ongoing</option>
                                    <option value="upcoming" {{ request('status') === 'upcoming'  ? 'selected' : '' }}>Upcoming</option>
                                    <option value="delivered"{{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                </select>
                            </div>

                            {{-- Type --}}
                            <div id="type" class="custom-select">
                                <select name="type" title="Select Type" id="typeSelect">
                                    <option value="">Type</option>
                                    <option value="commercial"  {{ request('type') === 'commercial'  ? 'selected' : '' }}>Commercial</option>
                                    <option value="residential" {{ request('type') === 'residential' ? 'selected' : '' }}>Residential</option>
                                    <option value="mixed"       {{ request('type') === 'mixed'       ? 'selected' : '' }}>Mixed</option>
                                </select>
                            </div>

                            {{-- Location — unique values from DB --}}
                            <div id="location" class="custom-select">
                                <select name="location" title="Select Location" id="locationSelect">
                                    <option value="">Location</option>
                                    @foreach ($locations as $loc)
                                        <option value="{{ $loc }}" {{ request('location') === $loc ? 'selected' : '' }}>
                                            {{ $loc }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== PROJECT GRID ==================== --}}
            <div id="itemsWrapperLinks" class="portfolio-wrap tall-grid fade-scalein-effect">
                <div id="itemsWrapper" class="portfolio">

                    @forelse($projects as $project)
                        @php
                            $featuredImg = $project->featured_image && file_exists(public_path($project->featured_image))
                                ? asset($project->featured_image)
                                : asset('placeholder.jpeg');

                            $slug = \Str::slug($project->title);
                            $url  = url("/project/{$slug}/{$project->id}");

                            $statusClass   = strtolower($project->status   ?? '');
                            $typeClass     = strtolower($project->type     ?? '');
                            $locationClass = $project->location            ?? '';
                        @endphp

                        <div class="item {{ $statusClass }} {{ $typeClass }} {{ $locationClass }} tall">
                            <a href="{{ $url }}">
                                <div class="item-parallax">
                                    <div class="item-appear">
                                        <div class="item-content">
                                            <div class="item-wrap-image">
                                                <img src="{{ $featuredImg }}"
                                                     class="item-image grid__item-img"
                                                     alt="{{ $project->title }}" loading="lazy" width="800" height="600">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="item-caption-wrapper">
                                        <div class="item-caption">
                                            <div class="item-title">{{ $project->title }}</div>
                                            <div class="item-cat">
                                                {{ strtolower($project->type ?? 'project') }} project
                                                @if($project->location)
                                                    at {{ $project->location }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                    @empty
                        <div style="padding:3rem;text-align:center;color:#aaa;width:100%;">
                            No projects found.
                        </div>
                    @endforelse

                </div>
                <div class="vc_row text-align-center" style="margin-top: 2rem;">
                    {{ $projects->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
            {{-- End project grid --}}

        </div>
    </div>

@endsection

{{-- ==================== PAGE-SPECIFIC SCRIPTS ==================== --}}
@push('scripts')
<script>
    // ── Custom select UI ─────────────────────────────────────────────────────
    (function () {
        var x, i, j, l, ll, selElmnt, a, b, c;
        x  = document.getElementsByClassName("custom-select");
        l  = x.length;
        for (i = 0; i < l; i++) {
            selElmnt = x[i].getElementsByTagName("select")[0];
            ll       = selElmnt.length;
            a        = document.createElement("DIV");
            a.setAttribute("class", "select-selected");
            a.innerHTML = selElmnt.options[selElmnt.selectedIndex].innerHTML;
            x[i].appendChild(a);
            b = document.createElement("DIV");
            b.setAttribute("class", "select-items select-hide");
            for (j = 1; j < ll; j++) {
                c = document.createElement("DIV");
                c.innerHTML = selElmnt.options[j].innerHTML;
                c.addEventListener("click", function (e) {
                    var y, i, k, s, h, sl, yl;
                    s  = this.parentNode.parentNode.getElementsByTagName("select")[0];
                    sl = s.length;
                    h  = this.parentNode.previousSibling;
                    for (i = 0; i < sl; i++) {
                        if (s.options[i].innerHTML == this.innerHTML) {
                            s.selectedIndex = i;
                            h.innerHTML     = this.innerHTML;
                            y  = this.parentNode.getElementsByClassName("same-as-selected");
                            yl = y.length;
                            for (k = 0; k < yl; k++) { y[k].removeAttribute("class"); }
                            this.setAttribute("class", "same-as-selected");
                            break;
                        }
                    }
                    h.click();
                });
                b.appendChild(c);
            }
            x[i].appendChild(b);
            a.addEventListener("click", function (e) {
                e.stopPropagation();
                closeAllSelect(this);
                this.nextSibling.classList.toggle("select-hide");
                this.classList.toggle("select-arrow-active");
            });
        }

        function closeAllSelect(elmnt) {
            var x, y, i, xl, yl, arrNo = [];
            x  = document.getElementsByClassName("select-items");
            y  = document.getElementsByClassName("select-selected");
            xl = x.length;
            yl = y.length;
            for (i = 0; i < yl; i++) {
                if (elmnt == y[i]) { arrNo.push(i); }
                else { y[i].classList.remove("select-arrow-active"); }
            }
            for (i = 0; i < xl; i++) {
                if (arrNo.indexOf(i)) { x[i].classList.add("select-hide"); }
            }
        }
        document.addEventListener("click", closeAllSelect);
    })();

    // ── Server-side filter: redirect on select change ─────────────────────────
    function applyFilters() {
        var params   = new URLSearchParams();
        var status   = document.getElementById('statusSelect').value;
        var type     = document.getElementById('typeSelect').value;
        var location = document.getElementById('locationSelect').value;
        if (status)   params.set('status',   status);
        if (type)     params.set('type',     type);
        if (location) params.set('location', location);
        window.location.href = '{{ url('/projects') }}' + (params.toString() ? '?' + params.toString() : '');
    }

    document.getElementById('statusSelect').addEventListener('change', applyFilters);
    document.getElementById('typeSelect').addEventListener('change', applyFilters);
    document.getElementById('locationSelect').addEventListener('change', applyFilters);

    // custom-select div click → trigger redirect after selectedIndex updates
    document.querySelectorAll('.filters .select-items div').forEach(function (div) {
        div.addEventListener('click', function () {
            setTimeout(applyFilters, 50);
        });
    });
</script>
@endpush
