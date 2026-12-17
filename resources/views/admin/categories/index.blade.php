@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
    <div class="page-shell post-page">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert" role="alert">{{ session('error') }}</div>
        @endif

        <div class="page-heading">
            <div>
                <p class="eyebrow">Admin / Categories</p>
                <h1>Kelola Kategori</h1>
            </div>
            <div class="post-heading-actions">
                <a href="{{ route('admin.dashboard.index') }}" class="button button-outline">Dashboard</a>
                <a href="{{ route('admin.categories.create') }}" class="button">Tambah Kategori</a>
            </div>
        </div>

        @if ($categories->isEmpty())
            <div class="empty-state">Belum ada kategori.</div>
        @else
            <div class="post-list">
                @foreach ($categories as $category)
                    <article class="post-card">
                        <div class="post-card-content">
                            <h2>{{ $category->name }}</h2>
                            <p class="post-card-meta">{{ $category->projects_count }} project</p>
                        </div>
                        <div class="post-card-actions">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                                class="button button-outline button-small">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button button-danger button-small">Hapus</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection