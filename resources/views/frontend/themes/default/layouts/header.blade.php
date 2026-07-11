<header class="fullscreen-menu">
                    <div id="header-container">
                        <div id="logo" class="hide-ball disable-drag">
                            <a href="{{ url('/') }}">
                                <img class="black-logo" src="{{ setting('branding.logo') ? asset('storage/'.setting('branding.logo')) : asset('frontend/images/logo.png') }}"
                                    alt="{{ setting('company.name', config('cms.company_name')) }} Logo">
                                <img class="white-logo" src="{{ setting('branding.logo') ? asset('storage/'.setting('branding.logo')) : asset('frontend/images/logo.png') }}"
                                    alt="{{ setting('company.name', config('cms.company_name')) }} Logo">
                            </a>
                        </div>
                        <nav>
                            <div class="nav-height">
                                <div class="outer">
                                    <div class="inner">
                                        <ul data-breakpoint="10025" class="flexnav">
                                            @if(isset($primaryMenu) && $primaryMenu->items->count() > 0)
                                                @foreach($primaryMenu->items as $item)
                                                    <li class="link menu-timeline {{ request()->is(ltrim($item->url, '/').'*') ? 'active' : '' }}">
                                                        <a href="{{ url($item->url ?? '#') }}" target="{{ $item->target }}" class="{{ request()->is(ltrim($item->url, '/').'*') ? 'active' : '' }}">
                                                            <div class="before-span"><span data-hover="{{ $item->title }}">{{ $item->title }}</span></div>
                                                        </a>
                                                        @if($item->children && $item->children->count() > 0)
                                                            <ul>
                                                                @foreach($item->children as $child)
                                                                    <li><a href="{{ url($child->url ?? '#') }}" target="{{ $child->target }}">{{ $child->title }}</a></li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            @else
                                                {{-- Fallback Menu --}}
                                                <li class="link menu-timeline"><a class="active" href="{{ url('/') }}">
                                                        <div class="before-span"><span data-hover="Home">Home</span></div>
                                                    </a></li>
                                                <li class="link menu-timeline"><a href="{{ url('/projects') }}">
                                                        <div class="before-span"><span data-hover="Projects">Projects</span>
                                                        </div>
                                                    </a></li>
                                                <li class="link menu-timeline"><a href="{{ url('/contact') }}">
                                                        <div class="before-span"><span data-hover="Contact">Contact</span>
                                                        </div>
                                                    </a></li>
                                            @endif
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
