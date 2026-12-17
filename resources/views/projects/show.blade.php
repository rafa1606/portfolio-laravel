@extends('layouts.app')

@section('title', $project->name . ' - Portfolio')

@php
    $paragraphs = $project->description
        ? array_values(array_filter(preg_split('/\R{2,}/', trim($project->description))))
        : [];

    // gambar layar HP (portrait) ditampilkan utuh, bukan dipotong menjadi pita lebar
    $isPortrait = function (?string $path): bool {
        $file = $path ? storage_path('app/public/' . $path) : null;
        $size = $file && is_file($file) ? @getimagesize($file) : false;

        return $size && $size[1] > $size[0];
    };
    $coverPortrait = $isPortrait($project->thumbnail);
    $galleryPortrait = $project->images->isNotEmpty() && $isPortrait($project->images->first()->image);
@endphp

@section('content')
<article class="page-shell case">
    <a class="back-link" href="{{ route('projects') }}">
        <x-icon name="arrow-left" :size="16" />
        Kembali ke Projects
    </a>

    <header class="case-header">
        <p class="section-label"><span aria-hidden="true">&gt;_ </span>{{ $project->category->name }}</p>
        <h1 class="case-title">{{ $project->name }}</h1>
        @if ($project->short_description)
        <p class="case-lead">{{ $project->short_description }}</p>
        @endif

        <div class="case-meta">
            <dl class="case-facts">
                <div>
                    <dt>Kategori</dt>
                    <dd>{{ $project->category->name }}</dd>
                </div>
                @if ($project->project_date)
                <div>
                    <dt>Tahun</dt>
                    <dd>{{ $project->project_date->format('Y') }}</dd>
                </div>
                @endif
            </dl>

            @if ($project->project_url || $project->repository_url)
            <div class="project-links">
                @if ($project->project_url)
                <a href="{{ $project->project_url }}" class="button" target="_blank" rel="noopener noreferrer">
                    Lihat Project
                    <x-icon name="arrow-up-right" :size="16" />
                    <span class="sr-only">(tab baru)</span>
                </a>
                @endif
                @if ($project->repository_url)
                <a href="{{ $project->repository_url }}" class="button button-outline" target="_blank" rel="noopener noreferrer">
                    <x-icon name="github" :size="16" />
                    Repository
                    <span class="sr-only">(tab baru)</span>
                </a>
                @endif
            </div>
            @endif
        </div>
    </header>

    @if ($project->thumbnail)
    <div @class(['case-cover', 'is-portrait' => $coverPortrait])>
        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}" decoding="async">
    </div>
    @endif

    @if ($paragraphs)
    <section class="case-block" aria-labelledby="case-about">
        <h2 id="case-about">Tentang proyek</h2>
        <div class="case-prose">
            @foreach ($paragraphs as $paragraph)
            <p>{!! nl2br(e($paragraph)) !!}</p>
            @endforeach
        </div>
    </section>
    @endif

    @if ($project->technologies->isNotEmpty())
    <section class="case-block" aria-labelledby="case-tech">
        <h2 id="case-tech">Teknologi</h2>
        <ul class="chip-list">
            @foreach ($project->technologies as $technology)
            <li class="tech-badge">{{ $technology->name }}</li>
            @endforeach
        </ul>
    </section>
    @endif

    @if ($project->images->isNotEmpty())
    <section class="case-block" aria-labelledby="case-gallery">
        <h2 id="case-gallery">Galeri</h2>
        <ul @class(['shot-grid', 'is-portrait' => $galleryPortrait])>
            @foreach ($project->images as $img)
            <li>
                <figure class="shot">
                    <a class="shot-frame" href="{{ asset('storage/' . $img->image) }}" target="_blank" rel="noopener noreferrer">
                        <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?: $project->name }}" loading="lazy" decoding="async">
                        <span class="sr-only">(buka gambar penuh di tab baru)</span>
                    </a>
                    @if ($img->caption)
                    <figcaption>{{ $img->caption }}</figcaption>
                    @endif
                </figure>
            </li>
            @endforeach
        </ul>
    </section>
    @endif

    <div class="case-footer">
        <a href="{{ route('projects') }}" class="button button-outline">
            <x-icon name="arrow-left" :size="16" />
            Kembali ke Projects
        </a>
    </div>
</article>
@endsection
