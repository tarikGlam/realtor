<header class="aura-header">
    <div class="aura-logo">
        <a href="{{ url('/') }}">
            @php($siteLogo = setting('branding.logo') ?: setting('company.logo'))
            @if($siteLogo)
                <img src="{{ Storage::url($siteLogo) }}" alt="{{ setting('company.name', 'BinHafiz') }}">
            @else
                {{ setting('company.name', 'BINHAFIZ') }}
            @endif
        </a>
    </div>

    <!-- Desktop Navigation -->
    <nav class="aura-nav">
        @php
            $primaryMenu = get_menu('primary');
        @endphp
        
        @if($primaryMenu && $primaryMenu->items->count() > 0)
            @foreach($primaryMenu->items->whereNull('parent_id') as $item)
                <a href="{{ $item->link() }}" class="{{ request()->url() == $item->link() ? 'active' : '' }}" {!! $item->target == '_blank' ? 'target="_blank" rel="noopener noreferrer"' : '' !!}>
                    {{ $item->title }}
                </a>
            @endforeach
        @else
            <!-- Fallback -->
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/projects') }}">Projects</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ url('/contact') }}">Contact</a>
        @endif
    </nav>

    <!-- Mobile Hamburger -->
    <div class="aura-hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
</header>

<!-- Mobile Menu Overlay -->
<div class="aura-mobile-menu">
    <ul>
        @if($primaryMenu && $primaryMenu->items->count() > 0)
            @foreach($primaryMenu->items->whereNull('parent_id') as $item)
                <li>
                    <a href="{{ $item->link() }}" {!! $item->target == '_blank' ? 'target="_blank" rel="noopener noreferrer"' : '' !!}>
                        {{ $item->title }}
                    </a>
                </li>
            @endforeach
        @else
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/projects') }}">Projects</a></li>
            <li><a href="{{ route('about') }}">About</a></li>
            <li><a href="{{ url('/contact') }}">Contact</a></li>
        @endif
    </ul>
</div>
