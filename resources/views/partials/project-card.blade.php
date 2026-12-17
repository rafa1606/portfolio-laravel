@php
    $heading = $heading ?? 'h3';
    $withTech = $withTech ?? false;
    $summary = $project->short_description ?: \Illuminate\Support\Str::limit((string) $project->description, 110);
@endphp

<a class="feature-card" href="{{ route('projects.show', $project) }}">
    <div class="feature-media">
        @if ($project->thumbnail)
        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}" loading="lazy" decoding="async">
        @else
        <span class="feature-media-empty" aria-hidden="true">{{ mb_substr($project->name, 0, 1) }}</span>
        @endif
    </div>
    <div class="feature-body">
        <p class="feature-category">{{ $project->category->name }}</p>
        <{{ $heading }} class="feature-title">{{ $project->name }}</{{ $heading }}>
        @if ($summary)
        <p class="feature-summary">{{ $summary }}</p>
        @endif
        @if ($withTech && $project->technologies->isNotEmpty())
        <ul class="chip-list" aria-label="Teknologi">
            @foreach ($project->technologies as $technology)
            <li class="tech-badge">{{ $technology->name }}</li>
            @endforeach
        </ul>
        @endif
        <span class="feature-link">
            Lihat detail
            <x-icon name="arrow-right" :size="18" />
        </span>
    </div>
</a>
