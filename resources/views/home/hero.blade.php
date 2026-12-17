<section class="hero" id="beranda" aria-labelledby="hero-title">
    <span class="dot-pattern" aria-hidden="true"></span>

    <div class="hero-grid">
        <div class="hero-copy">
            <p class="hero-chip enter"><span class="hero-chip-dot" aria-hidden="true"></span>Software Engineer</p>

            <h1 class="hero-title" id="hero-title">
                <span class="hero-line enter" style="--i: 1">Halo, aku</span>
                <span class="hero-line hero-line-accent enter" style="--i: 2">Rafa.</span>
            </h1>

            <p class="hero-sub enter" style="--i: 3">Senang membangun berbagai aplikasi, mulai dari web dan mobile hingga yang berbasis AI.</p>

            <div class="hero-actions enter" style="--i: 4">
                <a class="button button-secondary" href="{{ route('projects') }}">
                    Lihat proyek
                    <x-icon name="arrow-right" :size="18" />
                </a>
                <a class="button button-outline" href="{{ route('contact') }}">
                    <x-icon name="mail" :size="18" />
                    Kontak
                </a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-glow" aria-hidden="true"></div>

            <div class="hero-frame enter" style="--i: 2">
                <img class="hero-photo" src="{{ asset('images/rafa-hero.webp') }}" width="400" height="600" alt="Foto Rafa" fetchpriority="high" decoding="async">
            </div>

            <div class="hero-card hero-card-left enter" style="--i: 5">
                <div class="hero-card-inner">
                    <span class="hero-logo"><img src="{{ asset('images/ugm.png') }}" width="62" height="64" alt="Logo Universitas Gadjah Mada"></span>
                    <div>
                        <p class="hero-card-title">TRPL &middot; UGM</p>
                        <p class="hero-card-note">Sekolah Vokasi</p>
                    </div>
                </div>
            </div>

            <div class="hero-card hero-card-right enter" style="--i: 6">
                <div class="hero-card-inner">
                    <span class="hero-icons" aria-hidden="true">
                        <span class="hero-icon"><x-icon name="globe" :size="17" /></span>
                        <span class="hero-icon"><x-icon name="smartphone" :size="17" /></span>
                        <span class="hero-icon"><x-icon name="sparkles" :size="17" /></span>
                    </span>
                    <p class="hero-card-title">Web &middot; Mobile &middot; AI</p>
                </div>
            </div>

            <div class="hero-badge enter" style="--i: 7" aria-hidden="true">
                <svg class="hero-badge-ring" viewBox="0 0 90 90">
                    <defs>
                        <path id="hero-badge-circle" d="M45 45m-36 0a36 36 0 1 1 72 0a36 36 0 1 1 -72 0" />
                    </defs>
                    <text>
                        <textPath href="#hero-badge-circle" textLength="224">SOFTWARE ENGINEER &bull; YOGYAKARTA &bull;</textPath>
                    </text>
                </svg>
                <svg class="hero-badge-star" viewBox="-15 -15 30 30">
                    <path d="M0-15C1-4 3-1.6 13 0C3 1.6 1 4 0 15C-1 4-3 1.6-13 0C-3-1.6-1-4 0-15Z" />
                </svg>
            </div>
        </div>

        <div class="hero-corners enter" style="--i: 8">
            <p>TRPL UGM &middot; Angkatan 2025</p>
            <p>Sleman, Yogyakarta</p>
        </div>
    </div>
</section>
