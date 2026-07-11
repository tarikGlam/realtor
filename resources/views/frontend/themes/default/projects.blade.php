<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="Description" content=" " />
    <meta name="keywords" content=" " />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="HandheldFriendly" content="true" />
    <meta name="MobileOptimized" content="320" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> {{ config('cms.company_name') }} </title>
    <link rel="shortcut icon" href="{{ asset('frontend/images/favicon.ico') }}" type="image/ico" />
    <link href="{{ asset('frontend/css/style.css') }}" rel="stylesheet" />
    <link rel="preload" href="{{ asset('frontend/css/font-awesome.min.css') }}" as="style"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link href="{{ asset('frontend/css/font-awesome.min.css') }}" rel="stylesheet">
    </noscript>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap"
        as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    </noscript>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Noto+Serif&display=swap" as="style"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif&display=swap" rel="stylesheet">
    </noscript>

    <style>
        .scroll {
            display: none
        }

        .grid__item {
            position: relative;
            width: 100vw;
            max-width: 1380px;
            overflow: hidden
        }

        .grid__item-img {
            opacity: .7;
            position: absolute;
            top: 0;
            left: 0;
            display: block;
            height: 100%;
            width: 100%;
            margin: 3px;
            overflow: hidden;
            transform: scale(1);
            transition: transform 3s, opacity 1s
        }

        @media screen and (min-width:50em) {
            .grid {
                margin: 0 auto;
                max-width: 60%
            }

            .grid__item {
                width: 50%;
                float: left;
                height: 50vh
            }
        }

        @media screen and (max-width:600px) {
            .grid {
                max-width: 100%
            }

            .grid__item {
                width: 100%;
                float: none;
                height: 70vh
            }
        }
    </style>

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-4GS1CTXRGC"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-4GS1CTXRGC');
    </script>
</head>

<body class="hidden hidden-ball load-no-ajax" data-primary-color="#008140">
    <main>
        <div class="preloader-wrap" data-firstline="Stay" data-secondline="Relaxed">
            <div class="outer">
                <div class="inner">
                    <div class="trackbar">
                        <div class="preloader-intro"></div>
                        <div class="loadbar"></div>
                    </div>
                    <div class="percentage-intro">Loaded</div>
                    <div class="percentage-wrapper">
                        <div class="percentage" id="precent"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="cd-index cd-main-content">
            <div id="page-content" class="light-content" data-bgcolor="#202020">

                {{-- ==================== HEADER ==================== --}}
                <header class="fullscreen-menu">
                    <div id="header-container">
                        <div id="logo" class="hide-ball disable-drag">
                            <a href="{{ url('/') }}">
                                <img class="black-logo" src="{{ asset('frontend/images/logo.png') }}"
                                    alt="{{ config('cms.company_name') }} Logo">
                                <img class="white-logo" src="{{ asset('frontend/images/logo.png') }}"
                                    alt="{{ config('cms.company_name') }} Logo">
                            </a>
                        </div>
                        <nav>
                            <div class="nav-height">
                                <div class="outer">
                                    <div class="inner">
                                        <ul data-breakpoint="10025" class="flexnav">
                                            <li class="link menu-timeline"><a href="{{ url('/') }}">
                                                    <div class="before-span"><span data-hover="Home">Home</span></div>
                                                </a></li>
                                            <li class="link menu-timeline"><a class="active"
                                                    href="{{ url('/projects') }}">
                                                    <div class="before-span"><span data-hover="Projects">Projects</span>
                                                    </div>
                                                </a></li>
                                            <li class="link menu-timeline"><a data-type="page-transition"
                                                    href="{{ url('/stories') }}">
                                                    <div class="before-span"><span data-hover="Stories">Stories</span>
                                                    </div>
                                                </a></li>
                                            <li class="link menu-timeline"><a data-type="page-transition"
                                                    href="{{ url('/press-media') }}">
                                                    <div class="before-span"><span data-hover="Press &amp; Media">Press
                                                            &amp; Media</span></div>
                                                </a></li>
                                            <li class="link menu-timeline"><a data-type="page-transition"
                                                    href="{{ url('/about') }}">
                                                    <div class="before-span"><span data-hover="About">About</span></div>
                                                </a></li>
                                            <li class="link menu-timeline"><a data-type="page-transition"
                                                    href="{{ url('/career') }}">
                                                    <div class="before-span"><span data-hover="Career">Career</span>
                                                    </div>
                                                </a></li>
                                            <li class="link menu-timeline"><a data-type="page-transition"
                                                    href="{{ url('/contact') }}">
                                                    <div class="before-span"><span data-hover="Contact">Contact</span>
                                                    </div>
                                                </a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </nav>
                        <div class="button-wrap right menu disable-drag">
                            <div class="icon-wrap parallax-wrap">
                                <div class="button-icon parallax-element">
                                    <div id="burger-wrapper">
                                        <div id="menu-burger"><span></span><span></span><span></span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="button-text sticky right"><span data-hover="Menu">Menu</span></div>
                        </div>
                    </div>
                </header>

                {{-- ==================== CONTENT ==================== --}}
                <div id="content-scroll">
                    <div id="main">
                        <div id="hero">
                            <div id="hero-styles">
                                <div id="hero-caption" class="parallax-onscroll text-align-center">
                                    <video autoplay muted loop
                                        style="min-width:100%;min-height:60%;width:auto;height:auto;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);">
                                        <source src="{{ asset('frontend/images/bg/1634980866.mp4') }}"
                                            type="video/mp4">
                                    </video>
                                    <div class="inner">
                                        <h1 class="hero-title">Our projects</h1>
                                    </div>
                                </div>
                            </div>
                        </div>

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
                                                        <option value="ongoing"
                                                            {{ request('status') === 'ongoing' ? 'selected' : '' }}>
                                                            Ongoing</option>
                                                        <option value="upcoming"
                                                            {{ request('status') === 'upcoming' ? 'selected' : '' }}>
                                                            Upcoming</option>
                                                        <option value="delivered"
                                                            {{ request('status') === 'delivered' ? 'selected' : '' }}>
                                                            Delivered</option>
                                                    </select>
                                                </div>

                                                {{-- Type --}}
                                                <div id="type" class="custom-select">
                                                    <select name="type" title="Select Type" id="typeSelect">
                                                        <option value="">Type</option>
                                                        <option value="commercial"
                                                            {{ request('type') === 'commercial' ? 'selected' : '' }}>
                                                            Commercial</option>
                                                        <option value="residential"
                                                            {{ request('type') === 'residential' ? 'selected' : '' }}>
                                                            Residential</option>
                                                        <option value="mixed"
                                                            {{ request('type') === 'mixed' ? 'selected' : '' }}>
                                                            Mixed</option>
                                                    </select>
                                                </div>

                                                {{-- Location — unique values from DB --}}
                                                <div id="location" class="custom-select">
                                                    <select name="location" title="Select Location"
                                                        id="locationSelect">
                                                        <option value="">Location</option>
                                                        @foreach ($locations as $loc)
                                                            <option value="{{ $loc }}"
                                                                {{ request('location') === $loc ? 'selected' : '' }}>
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
                                                $featuredImg =
                                                    $project->featured_image &&
                                                    file_exists(public_path($project->featured_image))
                                                        ? asset($project->featured_image)
                                                        : asset('placeholder.jpeg');

                                                $slug = \Str::slug($project->title);
                                                $url = url("/project/{$slug}/{$project->id}");

                                                // CSS classes for JS filtering (keep backward-compat)
                                                $statusClass = strtolower($project->status ?? '');
                                                $typeClass = strtolower($project->type ?? '');
                                                $locationClass = $project->location ?? '';
                                            @endphp
                                            <div
                                                class="item {{ $statusClass }} {{ $typeClass }} {{ $locationClass }} tall">
                                                <a href="{{ $url }}">
                                                    <div class="item-parallax">
                                                        <div class="item-appear">
                                                            <div class="item-content">
                                                                <div class="item-wrap-image">
                                                                    <img src="{{ $featuredImg }}"
                                                                        class="item-image grid__item-img"
                                                                        alt="{{ $project->title }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="item-caption-wrapper">
                                                            <div class="item-caption">
                                                                <div class="item-title">{{ $project->title }}</div>
                                                                <div class="item-cat">
                                                                    {{ strtolower($project->type ?? 'project') }}
                                                                    project
                                                                    @if ($project->location)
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
                                </div>
                                {{-- End project grid --}}

                            </div>
                        </div>
                    </div>
                </div>

                {{-- ==================== FOOTER ==================== --}}
                <footer class="hidden row_padding_top">
                    <div class="footer-middle">
                        <img class="black-logo" src="{{ asset('frontend/images/logo.png') }}" alt="{{ config('cms.company_name') }} Logo">
                        <p>Atlas Rangs Plaza (Level 9 &amp; 10), 7 Sheikh Mujib Road, Agrabad C/A, Chittagong-4000,
                            Bangladesh</p>
                        <div class="socials-wrap disable-drag">
                            <ul class="socials">
                                <li><span class="parallax-wrap"><a class="parallax-element"
                                            href="https://www.facebook.com/RanksfcCTG/" target="_blank"><i
                                                class="fa fa-facebook"></i></a></span></li>
                                <li><span class="parallax-wrap"><a class="parallax-element"
                                            href="https://www.youtube.com/channel/UCSvLS6G-MOjuGRZRCTO62Xg"
                                            target="_blank"><i class="fa fa-youtube"></i></a></span></li>
                                <li><span class="parallax-wrap"><a class="parallax-element"
                                            href="https://www.linkedin.com/company/ranksfc" target="_blank"><i
                                                class="fa fa-linkedin"></i></a></span></li>
                                <li><span class="parallax-wrap"><a class="parallax-element"
                                            href="https://www.instagram.com/ranksfc/" target="_blank"><i
                                                class="fa fa-instagram"></i></a></span></li>
                            </ul>
                        </div>
                        <div class="copyright dark-section-container"
                            style="display:flex;justify-content:space-between">
                            <div>2020 © <a class="link" target="_blank" href="{{ url('/') }}">{{ config('cms.company_name') }}</a>.
                                All rights reserved. | Developed by <a class="link" target="_blank"
                                    href="https://lion-coders.com">LionCoders</a></div>
                            <div><a href="{{ url('/privacy-policy') }}">Privacy Policy</a></div>
                        </div>
                    </div>
                </footer>

                <div id="app"></div>
            </div>
        </div>
    </main>

    <div class="cd-cover-layer"></div>
    <div id="magic-cursor">
        <div id="ball">
            <div id="ball-drag-x"></div>
            <div id="ball-drag-y"></div>
            <div id="ball-loader"></div>
        </div>
    </div>
    <div id="clone-image"></div>
    <div id="rotate-device"></div>

    <div class="fb-livechat">
        <div class="ctrlq fb-overlay"></div>
        <div class="fb-widget">
            <div class="ctrlq fb-close"></div>
            <div class="fb-page" data-href="https://www.facebook.com/RanksfcCTG/" data-tabs="messages"
                data-width="360" data-height="400" data-small-header="true" data-hide-cover="true"
                data-show-facepile="false">
                <blockquote cite="https://www.facebook.com/RanksfcCTG/" class="fb-xfbml-parse-ignore"></blockquote>
            </div>
            <div id="fb-root"></div>
        </div>
        <a href="https://facebook.com/RFPLCTG/" title="Send us a message on Facebook" class="ctrlq fb-button"></a>
    </div>

    <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.5/ScrollMagic.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.5/plugins/animation.gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/1.20.2/utils/Draggable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r83/three.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.imagesloaded/4.1.4/imagesloaded.pkgd.js"></script>
    <script type="text/javascript"
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCpK1sWi3J3EbUOkF_K4-UHzi285HyFX5M&sensor=false"></script>
    <script src="{{ asset('frontend/js/clapatwebgl.js') }}"></script>
    <script src="{{ asset('frontend/js/hover.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins.js') }}"></script>
    <script src="{{ asset('frontend/js/scripts.js') }}"></script>
    <script src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v2.9"></script>

    <script>
        // ── Facebook live chat ────────────────────────────────────────────────────
        $(document).ready(function() {
            var t = {
                delay: 125,
                overlay: $(".fb-overlay"),
                widget: $(".fb-widget"),
                button: $(".fb-button")
            };
            setTimeout(function() {
                $("div.fb-livechat").fadeIn();
            }, 8 * t.delay);
            $(".ctrlq").on("click", function(e) {
                e.preventDefault();
                if (t.overlay.is(":visible")) {
                    t.overlay.fadeOut(t.delay);
                    t.widget.stop().animate({
                        bottom: 0,
                        opacity: 0
                    }, 2 * t.delay, function() {
                        $(this).hide("slow");
                        t.button.show();
                    });
                } else {
                    t.button.fadeOut("medium", function() {
                        t.widget.stop().show().animate({
                            bottom: "30px",
                            opacity: 1
                        }, 2 * t.delay);
                        t.overlay.fadeIn(t.delay);
                    });
                }
            });
        });

        // ── Custom select UI ─────────────────────────────────────────────────────
        (function() {
            var x, i, j, l, ll, selElmnt, a, b, c;
            x = document.getElementsByClassName("custom-select");
            l = x.length;
            for (i = 0; i < l; i++) {
                selElmnt = x[i].getElementsByTagName("select")[0];
                ll = selElmnt.length;
                a = document.createElement("DIV");
                a.setAttribute("class", "select-selected");
                a.innerHTML = selElmnt.options[selElmnt.selectedIndex].innerHTML;
                x[i].appendChild(a);
                b = document.createElement("DIV");
                b.setAttribute("class", "select-items select-hide");
                for (j = 1; j < ll; j++) {
                    c = document.createElement("DIV");
                    c.innerHTML = selElmnt.options[j].innerHTML;
                    c.addEventListener("click", function(e) {
                        var y, i, k, s, h, sl, yl;
                        s = this.parentNode.parentNode.getElementsByTagName("select")[0];
                        sl = s.length;
                        h = this.parentNode.previousSibling;
                        for (i = 0; i < sl; i++) {
                            if (s.options[i].innerHTML == this.innerHTML) {
                                s.selectedIndex = i;
                                h.innerHTML = this.innerHTML;
                                y = this.parentNode.getElementsByClassName("same-as-selected");
                                yl = y.length;
                                for (k = 0; k < yl; k++) {
                                    y[k].removeAttribute("class");
                                }
                                this.setAttribute("class", "same-as-selected");
                                break;
                            }
                        }
                        h.click();
                    });
                    b.appendChild(c);
                }
                x[i].appendChild(b);
                a.addEventListener("click", function(e) {
                    e.stopPropagation();
                    closeAllSelect(this);
                    this.nextSibling.classList.toggle("select-hide");
                    this.classList.toggle("select-arrow-active");
                });
            }

            function closeAllSelect(elmnt) {
                var x, y, i, xl, yl, arrNo = [];
                x = document.getElementsByClassName("select-items");
                y = document.getElementsByClassName("select-selected");
                xl = x.length;
                yl = y.length;
                for (i = 0; i < yl; i++) {
                    if (elmnt == y[i]) {
                        arrNo.push(i);
                    } else {
                        y[i].classList.remove("select-arrow-active");
                    }
                }
                for (i = 0; i < xl; i++) {
                    if (arrNo.indexOf(i)) {
                        x[i].classList.add("select-hide");
                    }
                }
            }
            document.addEventListener("click", closeAllSelect);
        })();

        // ── Server-side filter: redirect on select change ─────────────────────────
        // যেকোনো dropdown পরিবর্তন হলে GET request দিয়ে page reload হবে
        function applyFilters() {
            var params = new URLSearchParams();
            var status = document.getElementById('statusSelect').value;
            var type = document.getElementById('typeSelect').value;
            var location = document.getElementById('locationSelect').value;
            if (status) params.set('status', status);
            if (type) params.set('type', type);
            if (location) params.set('location', location);
            window.location.href = '{{ url('/projects') }}' + (params.toString() ? '?' + params.toString() : '');
        }

        document.getElementById('statusSelect').addEventListener('change', applyFilters);
        document.getElementById('typeSelect').addEventListener('change', applyFilters);
        document.getElementById('locationSelect').addEventListener('change', applyFilters);

        // custom-select div click → trigger the underlying <select> change event
        // (custom UI updates selectedIndex, then we fire our redirect)
        document.querySelectorAll('.filters .select-items div').forEach(function(div) {
            div.addEventListener('click', function() {
                // slight delay so the custom-select script updates selectedIndex first
                setTimeout(applyFilters, 50);
            });
        });
    </script>
</body>

</html>
