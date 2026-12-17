@extends('layouts.app')

@section('title', 'Kontak - Portfolio')

@section('content')
<div class="page-shell">
    <x-page-intro label="kontak" title="Mari ngobrol.">
        Kalau ada ide proyek atau ajakan kolaborasi, kirim lewat form ini atau langsung ke email saya.
    </x-page-intro>

    <div class="contact-layout">
        <div class="form-card contact-form">
            <h2 class="sr-only">Kirim pesan</h2>

            @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
            <div class="alert" role="alert">
                <p class="alert-title">Pesan belum terkirim. Periksa isian berikut:</p>
                <ul class="alert-list">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="name">Nama</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-input" autocomplete="name" @error('name') aria-invalid="true" @enderror>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-input" autocomplete="email" @error('email') aria-invalid="true" @enderror>
                </div>
                <div class="form-group">
                    <label class="form-label" for="subject">Subjek</label>
                    <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="form-input" @error('subject') aria-invalid="true" @enderror>
                </div>
                <div class="form-group">
                    <label class="form-label" for="message">Pesan</label>
                    <textarea name="message" id="message" rows="6" class="form-input" @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="button">
                        <x-icon name="mail" :size="16" />
                        Kirim Pesan
                    </button>
                </div>
            </form>
        </div>

        <aside class="contact-aside" aria-labelledby="kontak-langsung">
            <h2 class="subheading" id="kontak-langsung">Atau langsung</h2>
            @include('partials.socials', ['detailed' => true])
        </aside>
    </div>
</div>
@endsection
