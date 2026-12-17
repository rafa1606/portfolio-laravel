<section class="section" id="proyek" aria-labelledby="proyek-title">
    <div class="section-inner">
        <header data-reveal>
            <p class="section-label"><span aria-hidden="true">&gt;_ </span>proyek</p>
            <h2 class="section-title" id="proyek-title">Proyek pilihan.</h2>
        </header>

        @if ($featured->isEmpty())
        <div class="empty-state feature-empty">Belum ada project unggulan.</div>
        @else
        <ul class="feature-grid">
            @foreach ($featured as $project)
            <li @class(['feature-item', 'is-wide' => $loop->first || ($loop->last && $loop->iteration % 2 === 0)]) data-reveal style="--i: {{ $loop->index % 2 }}">
                @include('partials.project-card', ['project' => $project])
            </li>
            @endforeach
        </ul>
        @endif

        <div class="feature-actions" data-reveal>
            <a class="button button-outline" href="{{ route('projects') }}">
                Lihat semua proyek
                <x-icon name="arrow-right" :size="18" />
            </a>
        </div>
    </div>
</section>
