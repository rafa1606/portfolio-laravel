@php
    $detailed = $detailed ?? false;
    $socials = [
        ['label' => 'Email', 'account' => 'rafairham80@gmail.com', 'icon' => 'mail', 'href' => 'mailto:rafairham80@gmail.com', 'external' => false],
        ['label' => 'GitHub', 'account' => '@rafa1606', 'icon' => 'github', 'href' => 'https://github.com/rafa1606', 'external' => true],
        ['label' => 'LinkedIn', 'account' => 'Rafa Irhamniyansyah Achmad', 'icon' => 'linkedin', 'href' => 'https://www.linkedin.com/in/rafa-irhamniyansyah-achmad-810a76381', 'external' => true],
        ['label' => 'Instagram', 'account' => '@rafansyahhh._', 'icon' => 'instagram', 'href' => 'https://www.instagram.com/rafansyahhh._/', 'external' => true],
    ];
@endphp

<ul @class(['social-list' => ! $detailed, 'contact-list' => $detailed])>
    @foreach ($socials as $social)
    <li @if ($detailed) data-reveal style="--i: {{ $loop->index }}" @endif>
        <a @class(['pill-link' => ! $detailed, 'contact-row' => $detailed]) href="{{ $social['href'] }}" @if ($social['external']) target="_blank" rel="noopener noreferrer" @endif>
            <x-icon :name="$social['icon']" :size="$detailed ? 22 : 20" />
            @if ($detailed)
            <span class="sr-only">{{ $social['label'] }}: </span>{{ $social['account'] }}
            @if ($social['external'])<span class="sr-only">(tab baru)</span>@endif
            <x-icon class="contact-row-end" name="arrow-up-right" :size="18" />
            @else
            {{ $social['label'] }}
            @if ($social['external'])<span class="sr-only">(tab baru)</span>@endif
            @endif
        </a>
    </li>
    @endforeach
</ul>
