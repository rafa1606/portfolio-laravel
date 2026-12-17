@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <div class="page-shell">
        <div class="form-card">
            <p class="eyebrow">Admin / Categories</p>
            <h1>Edit Kategori</h1>

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="alert" role="alert">{{ $error }}</div>
                @endforeach
            @endif

            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label class="form-label" for="name">Nama kategori</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                        class="form-input">
                </div>
                <div class="form-actions">
                    <button type="submit" class="button">Simpan Perubahan</button>
                    <a href="{{ route('admin.categories.index') }}" class="button button-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection