<footer class="site-footer" id="footer">
    <span class="dot-pattern" aria-hidden="true"></span>

    <div class="site-footer-inner">
        <h2>Terima kasih sudah mampir.</h2>

        @include('partials.socials')

        <nav class="footer-nav" aria-label="Tautan halaman">
            <ul>
                <li><a class="pill-link pill-link-quiet" href="{{ route('home') }}">Home</a></li>
                <li><a class="pill-link pill-link-quiet" href="{{ route('projects') }}">Projects</a></li>
                <li><a class="pill-link pill-link-quiet" href="{{ route('about') }}">About</a></li>
                <li><a class="pill-link pill-link-quiet" href="{{ route('education') }}">Education</a></li>
                <li><a class="pill-link pill-link-quiet" href="{{ route('contact') }}">Kontak</a></li>
            </ul>
        </nav>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Rafa Irhamniyansyah Achmad</p>
            <p>Dibangun dengan Laravel &middot; Yogyakarta</p>
            <a class="pill-link footer-top" href="#top">
                <x-icon name="arrow-up" :size="18" />
                Kembali ke atas
            </a>
        </div>
    </div>
</footer>
