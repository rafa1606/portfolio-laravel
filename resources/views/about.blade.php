@extends('layouts.app')

@section('title', 'About - Portfolio')

@section('content')
    <div class="page-shell">
        <x-page-intro label="tentang" title="Tentang saya." />

        @include('partials.about-bio')

        <div class="about-extra">
            <article class="info-card">
                <h2 class="info-card-title">Fokus</h2>
                <p>Web development, problem solving, dan eksplorasi teknologi yang membuat pekerjaan terasa lebih manusiawi.</p>
            </article>
            <article class="info-card">
                <h2 class="info-card-title">Kontak</h2>
                <p><a class="text-link" href="mailto:rafairhamniyansyah@mail.ugm.ac.id">rafairhamniyansyah@mail.ugm.ac.id</a></p>
            </article>
        </div>
    </div>
@endsection
