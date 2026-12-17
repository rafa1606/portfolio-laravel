@extends('layouts.app')

@section('title', 'Education - Portfolio')

@section('content')
    <div class="page-shell">
        <x-page-intro label="pendidikan" title="Riwayat pendidikan." />

        <ol class="timeline education-timeline">
            <li class="timeline-item" data-reveal>
                <span class="timeline-dot" aria-hidden="true"><x-icon name="graduation-cap" :size="16" /></span>
                <p class="timeline-period">2025 - sekarang</p>
                <h2 class="timeline-role">Teknologi Rekayasa Perangkat Lunak</h2>
                <p class="timeline-org">Sekolah Vokasi, Universitas Gadjah Mada</p>
            </li>
        </ol>
    </div>
@endsection
