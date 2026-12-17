<section class="section" id="kontak" aria-labelledby="kontak-title">
    <div class="section-inner cta-grid">
        <div data-reveal>
            <p class="section-label"><span aria-hidden="true">&gt;_ </span>kontak</p>
            <h2 class="cta-title section-title" id="kontak-title">Mari ngobrol.</h2>
            <p class="cta-text">Kalau ada ide proyek atau ajakan kolaborasi, kirim lewat form kontak atau langsung ke email saya.</p>
            <div class="cta-actions">
                <a class="button button-secondary" href="{{ route('contact') }}">
                    <x-icon name="mail" :size="18" />
                    Buka form kontak
                </a>
            </div>
        </div>

        @include('partials.socials', ['detailed' => true])
    </div>
</section>
