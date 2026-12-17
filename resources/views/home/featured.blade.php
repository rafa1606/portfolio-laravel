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
                <a class="feature-card" href="{{ route('projects.show', $project) }}">
                    <div class="feature-media">
                        @if ($project->thumbnail)
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}" loading="lazy" decoding="async">
                        @else
                        <span class="feature-media-empty" aria-hidden="true">{{ mb_substr($project->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <div class="feature-body">
                        <p class="feature-category">{{ $project->category->name }}</p>
                        <h3 class="feature-title">{{ $project->name }}</h3>
                        <p class="feature-summary">{{ $project->short_description }}</p>
                        <span class="feature-link">
                            Lihat detail
                            <x-icon name="arrow-right" :size="18" />
                        </span>
                    </div>
                </a>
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
