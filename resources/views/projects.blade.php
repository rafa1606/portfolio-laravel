@extends('layouts.app')

@section('title', 'Projects - Portfolio')

@section('content')
<div class="page-shell">
    <x-page-intro label="proyek" title="Semua proyek." :back="route('home')" back-label="Kembali ke beranda">
        Cari berdasarkan kata kunci, kategori, atau teknologi yang dipakai.
    </x-page-intro>

    <form action="{{ route('projects') }}" method="GET" class="filter-bar filter-bar-public" role="search">
        <input type="search" name="search" value="{{ $search }}" placeholder="Cari project" aria-label="Cari project" class="form-input">
        <select name="category" aria-label="Filter kategori" class="form-input">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
            <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>
            @endforeach
        </select>
        <select name="technology" aria-label="Filter technology" class="form-input">
            <option value="">Semua technology</option>
            @foreach ($technologies as $t)
            <option value="{{ $t->slug }}" @selected(request('technology') === $t->slug)>{{ $t->name }}</option>
            @endforeach
        </select>
        <select name="sort" aria-label="Urutkan" class="form-input">
            <option value="">Terbaru</option>
            <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
            <option value="az" @selected(in_array(request('sort'), ['az', 'judul'], true))>A-Z</option>
            <option value="tanggal" @selected(request('sort') === 'tanggal')>Tanggal project</option>
        </select>
        <button type="submit" class="button">
            <x-icon name="search" :size="16" />
            Cari
        </button>
        <a href="{{ route('projects') }}" class="button button-outline">Reset</a>
    </form>

    <p class="muted result-count" role="status">{{ $projects->total() }} hasil ditemukan</p>

    @if ($projects->isEmpty())
    <div class="empty-state catalog-empty">Tidak ada project yang cocok.</div>
    @else
    <ul class="catalog-grid">
        @foreach ($projects as $project)
        <li>
            @include('partials.project-card', ['project' => $project, 'heading' => 'h2', 'withTech' => true])
        </li>
        @endforeach
    </ul>
    @endif

    <div class="pagination-wrap">
        {{ $projects->links() }}
    </div>
</div>
@endsection
