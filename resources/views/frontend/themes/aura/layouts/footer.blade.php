<footer class="aura-footer">
    <div class="aura-container">
        <div class="aura-grid">
            <!-- Brand Column -->
            <div style="grid-column: span 4;">
                <h5 class="aura-logo">{{ setting('company.name', 'BINHAFIZ') }}</h5>
                <p style="color: var(--aura-text-muted); margin-top: 1.5rem; max-width: 80%;">
                    An ultra-minimalist, avant-garde real estate developer focused on modern architecture and premium living spaces.
                </p>
            </div>

            <!-- Links Column -->
            <div style="grid-column: span 2; grid-column-start: 6;">
                <h5>Navigation</h5>
                <ul style="display: flex; flex-direction: column; gap: 0.8rem;">
                    @php $footerMenu = get_menu('footer'); @endphp
                    @if($footerMenu && $footerMenu->items->count() > 0)
                        @foreach($footerMenu->items->whereNull('parent_id') as $item)
                            <li><a href="{{ $item->link() }}">{{ $item->title }}</a></li>
                        @endforeach
                    @else
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ route('frontend.projects') }}">Projects</a></li>
                        <li><a href="{{ route('frontend.about') }}">About</a></li>
                        <li><a href="{{ route('frontend.contact') }}">Contact</a></li>
                    @endif
                </ul>
            </div>

            <!-- Contact Column -->
            <div style="grid-column: span 3; grid-column-start: 8;">
                <h5>Contact</h5>
                <ul style="display: flex; flex-direction: column; gap: 0.8rem;">
                    @if(setting('contact.address'))
                        <li>{{ setting('contact.address') }}</li>
                    @endif
                    @if(setting('contact.phone'))
                        <li><a href="tel:{{ setting('contact.phone') }}">{{ setting('contact.phone') }}</a></li>
                    @endif
                    @if(setting('contact.email'))
                        <li><a href="mailto:{{ setting('contact.email') }}">{{ setting('contact.email') }}</a></li>
                    @endif
                </ul>
            </div>

            <!-- Social Column -->
            <div style="grid-column: span 2; grid-column-start: 11;">
                <h5>Social</h5>
                <ul style="display: flex; flex-direction: column; gap: 0.8rem;">
                    @if(setting('social.facebook'))
                        <li><a href="{{ setting('social.facebook') }}" target="_blank">Facebook</a></li>
                    @endif
                    @if(setting('social.twitter'))
                        <li><a href="{{ setting('social.twitter') }}" target="_blank">Twitter</a></li>
                    @endif
                    @if(setting('social.instagram'))
                        <li><a href="{{ setting('social.instagram') }}" target="_blank">Instagram</a></li>
                    @endif
                    @if(setting('social.linkedin'))
                        <li><a href="{{ setting('social.linkedin') }}" target="_blank">LinkedIn</a></li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="aura-footer-bottom">
            <div>&copy; {{ date('Y') }} {{ setting('company.name', 'BinHafiz') }}. All rights reserved.</div>
            <div>
                <a href="#" style="margin-right: 2rem;">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
