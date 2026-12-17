@php
    $navLinks = [
        ['label' => 'Home', 'route' => 'home', 'active' => ['home']],
        ['label' => 'Projects', 'route' => 'projects', 'active' => ['projects', 'projects.show']],
        ['label' => 'About', 'route' => 'about', 'active' => ['about']],
        ['label' => 'Education', 'route' => 'education', 'active' => ['education']],
        ['label' => 'Kontak', 'route' => 'contact', 'active' => ['contact']],
        ['label' => 'Posts', 'route' => 'posts.index', 'active' => ['posts.*']],
    ];
@endphp

<header class="site-header">
    <nav class="nav-pill" aria-label="Navigasi utama">
        <a class="brand" href="{{ route('home') }}">Rafa</a>

        <div class="nav-links" id="nav-menu" data-open="false">
            @foreach ($navLinks as $link)
            @php($isActive = request()->routeIs(...$link['active']))
            <a @class(['nav-link', 'active' => $isActive]) href="{{ route($link['route']) }}" @if ($isActive) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach

            @auth
            @if (Auth::user()->role === 'admin')
            <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard.index') }}">Dashboard</a>
            @endif
            <a class="nav-link {{ request()->routeIs('profile.saya') ? 'active' : '' }}" href="{{ route('profile.saya') }}">Profil</a>
            <span class="nav-link nav-note">Halo, {{ Auth::user()->name }}</span>
            <form class="nav-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link">Logout</button>
            </form>
            @endauth

            @guest
            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
            @endguest
        </div>

        <div class="nav-tools">
            <button type="button" class="icon-button" data-theme-toggle aria-label="Mode gelap" aria-pressed="true">
                <x-icon name="moon" class="icon-moon" />
                <x-icon name="sun" class="icon-sun" />
            </button>
            <button type="button" class="icon-button nav-burger" data-nav-toggle aria-label="Buka menu" aria-expanded="false" aria-controls="nav-menu">
                <x-icon name="menu" class="icon-menu" />
                <x-icon name="x" class="icon-close" />
            </button>
        </div>
    </nav>
</header>
