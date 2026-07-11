{{-- ==================== FOOTER ==================== --}}
                <footer class="hidden row_padding_top">
                    <div class="footer-middle">
                        <img class="black-logo" src="{{ setting('branding.logo') ? asset('storage/'.setting('branding.logo')) : asset('frontend/images/logo.png') }}" alt="{{ setting('company.name', config('cms.company_name')) }} Logo">
                        <p>{!! nl2br(e(setting('contact.address', 'Atlas Rangs Plaza (Level 9 & 10), 7 Sheikh Mujib Road, Agrabad C/A, Chittagong-4000, Bangladesh'))) !!}</p>
                        
                        {{-- Social Links --}}
                        <div class="socials-wrap disable-drag">
                            <ul class="socials">
                                @if(setting('social.facebook'))
                                <li><span class="parallax-wrap"><a class="parallax-element" href="{{ setting('social.facebook') }}" target="_blank"><i class="fa fa-facebook"></i></a></span></li>
                                @endif
                                @if(setting('social.youtube'))
                                <li><span class="parallax-wrap"><a class="parallax-element" href="{{ setting('social.youtube') }}" target="_blank"><i class="fa fa-youtube"></i></a></span></li>
                                @endif
                                @if(setting('social.linkedin'))
                                <li><span class="parallax-wrap"><a class="parallax-element" href="{{ setting('social.linkedin') }}" target="_blank"><i class="fa fa-linkedin"></i></a></span></li>
                                @endif
                                @if(setting('social.instagram'))
                                <li><span class="parallax-wrap"><a class="parallax-element" href="{{ setting('social.instagram') }}" target="_blank"><i class="fa fa-instagram"></i></a></span></li>
                                @endif
                            </ul>
                        </div>
                        
                        <div class="copyright dark-section-container" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;">
                            <div> {{ date('Y') }} © <a class="link" target="_blank" href="{{ url('/') }}">{{ setting('company.name', config('cms.company_name')) }}</a>. All rights reserved. 
                                @if(setting('company.tagline')) | {{ setting('company.tagline') }} @endif
                            </div>
                            
                            {{-- Footer Menu --}}
                            <div>
                                @if(isset($footerMenu) && $footerMenu->items->count() > 0)
                                    @foreach($footerMenu->items as $item)
                                        <a href="{{ url($item->url ?? '#') }}" target="{{ $item->target }}" style="margin-left: 15px;">{{ $item->title }}</a>
                                    @endforeach
                                @else
                                    <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </footer>
