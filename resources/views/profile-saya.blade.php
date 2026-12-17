@extends('layouts.app')

@section('title', 'Profil Saya - Portfolio')

@section('content')
    <div class="page-shell">
        <x-page-intro label="akun" title="Profil saya." />

        <dl class="profile-grid">
            <div class="info-card">
                <dt>Nama</dt>
                <dd>{{ Auth::user()->name }}</dd>
            </div>
            <div class="info-card">
                <dt>Email</dt>
                <dd>{{ Auth::user()->email }}</dd>
            </div>
            <div class="info-card">
                <dt>Peran</dt>
                <dd>{{ Auth::user()->role }}</dd>
            </div>
        </dl>
    </div>
@endsection
