@props(['label', 'title', 'back' => null, 'backLabel' => 'Kembali'])

<header {{ $attributes->class(['page-intro']) }}>
    @if ($back)
    <a class="back-link" href="{{ $back }}">
        <x-icon name="arrow-left" :size="16" />
        {{ $backLabel }}
    </a>
    @endif
    <p class="section-label"><span aria-hidden="true">&gt;_ </span>{{ $label }}</p>
    <h1>{{ $title }}</h1>
    @if (trim((string) $slot) !== '')
    <p class="page-intro-text">{{ $slot }}</p>
    @endif
</header>
