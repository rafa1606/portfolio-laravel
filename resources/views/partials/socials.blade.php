@php
    $socials = [
        ['label' => 'Email', 'icon' => 'mail', 'href' => 'mailto:rafairham80@gmail.com', 'external' => false],
        ['label' => 'GitHub', 'icon' => 'github', 'href' => 'https://github.com/rafa1606', 'external' => true],
        ['label' => 'LinkedIn', 'icon' => 'linkedin', 'href' => 'https://www.linkedin.com/in/rafa-irhamniyansyah-achmad-810a76381', 'external' => true],
        ['label' => 'Instagram', 'icon' => 'instagram', 'href' => 'https://www.instagram.com/rafansyahhh._/', 'external' => true],
    ];
@endphp

<ul class="social-list">
    @foreach ($socials as $social)
    <li>
        <a class="pill-link" href="{{ $social['href'] }}" @if ($social['external']) target="_blank" rel="noopener noreferrer" @endif>
            <x-icon :name="$social['icon']" />
            {{ $social['label'] }}
            @if ($social['external'])<span class="sr-only">(tab baru)</span>@endif
        </a>
    </li>
    @endforeach
</ul>
