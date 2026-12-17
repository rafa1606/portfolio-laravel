@php
    $awards = [
        [
            'title' => 'Juara 1 Best Tactic',
            'category' => 'Kategori Soccer Senior',
            'event' => 'Kejuaraan Nasional Turnamen Robotika Indonesia Piala Ketua MPR RI 2024',
            'organizer' => 'Persatuan Robotika Seluruh Indonesia (PRSI)',
            'place' => 'Jakarta, 17-19 Mei 2024',
            'photos' => [
                ['file' => 'prestasi-best-taktik-mpr-2024.webp', 'alt' => 'Tiga anggota tim berjaket putih memegang piala dan piagam Best Taktik di dalam gedung olahraga'],
                ['file' => 'prestasi-sumo-senior-harapan1-mpr-2024.webp', 'alt' => 'Tiga anggota tim memegang medali dan piagam di area turnamen pada malam hari'],
            ],
        ],
        [
            'title' => 'Juara 1 Sumo Robot Competition',
            'category' => null,
            'event' => 'Fukuro Robotic Competition and Schooling (FRCS)',
            'organizer' => 'Tim Fukuro UGM',
            'place' => 'Yogyakarta, 18 November 2023',
            'photos' => [
                ['file' => 'prestasi-sumo-juara1-fukuro-ugm.webp', 'alt' => 'Tiga anggota tim berjaket putih memegang piala dan papan Juara 1 Sumo Robot Competition'],
            ],
        ],
    ];

    $experiences = [
        ['icon' => 'code', 'role' => 'Member Hacker Frontend', 'org' => 'GDGoC UGM', 'period' => 'Des 2026 - sekarang', 'summary' => null],
        ['icon' => 'cpu', 'role' => 'Anggota Divisi IoT', 'org' => 'KOMATIK UGM', 'period' => 'Sejak Maret 2026', 'summary' => null],
        ['icon' => 'sparkles', 'role' => 'SERIES 2026', 'org' => null, 'period' => null, 'summary' => 'Menyusun konsep simbolisasi pembukaan dan penutupan.'],
        ['icon' => 'shield', 'role' => 'Divisi Keamanan', 'org' => 'Event Liga TRPL', 'period' => 'Okt - Des 2025', 'summary' => null],
        ['icon' => 'palette', 'role' => 'Staf IT dan Desain', 'org' => 'MBI Big Fair 14', 'period' => 'Okt 2023 - Mar 2024', 'summary' => 'Mendesain kaos dan merchandise, serta menangani live streaming.'],
        ['icon' => 'wallet', 'role' => 'Bendahara Divisi Kementerian Komunikasi dan Informasi', 'org' => 'OSIS', 'period' => '2023 - 2024', 'summary' => 'Kementerian terbaik pada masa kepengurusan itu.'],
    ];
@endphp

<section class="section" id="pengalaman" aria-labelledby="pengalaman-title">
    <div class="section-inner">
        <header data-reveal>
            <p class="section-label"><span aria-hidden="true">&gt;_ </span>pengalaman</p>
            <h2 class="section-title" id="pengalaman-title">Pengalaman &amp; prestasi.</h2>
        </header>

        <div class="subsection">
            <h3 class="subheading" data-reveal>Prestasi</h3>

            <ul class="award-grid">
                @foreach ($awards as $award)
                <li data-reveal style="--i: {{ $loop->index }}">
                    <article class="award">
                        <div class="award-photos" style="--n: {{ count($award['photos']) }}">
                            @foreach ($award['photos'] as $photo)
                            <img src="{{ asset('images/prestasi/' . $photo['file']) }}" width="800" height="1067" alt="{{ $photo['alt'] }}" loading="lazy" decoding="async">
                            @endforeach
                        </div>
                        <div class="award-body">
                            <h4 class="award-title">{{ $award['title'] }}</h4>
                            @if ($award['category'])
                            <p class="award-category">{{ $award['category'] }}</p>
                            @endif
                            <dl class="award-meta">
                                <div><dt>Ajang</dt><dd>{{ $award['event'] }}</dd></div>
                                <div><dt>Penyelenggara</dt><dd>{{ $award['organizer'] }}</dd></div>
                                <div><dt>Waktu dan tempat</dt><dd>{{ $award['place'] }}</dd></div>
                            </dl>
                        </div>
                    </article>
                </li>
                @endforeach
            </ul>
        </div>

        <div class="experience-grid">
            <h3 class="subheading" data-reveal>Pengalaman</h3>

            <ol class="timeline">
                @foreach ($experiences as $experience)
                <li @class(['timeline-item', 'timeline-item-solo' => ! $experience['period']]) data-reveal>
                    <span class="timeline-dot" aria-hidden="true"><x-icon :name="$experience['icon']" :size="16" /></span>
                    @if ($experience['period'])
                    <p class="timeline-period">{{ $experience['period'] }}</p>
                    @endif
                    <h4 class="timeline-role">{{ $experience['role'] }}</h4>
                    @if ($experience['org'])
                    <p class="timeline-org">{{ $experience['org'] }}</p>
                    @endif
                    @if ($experience['summary'])
                    <p class="timeline-summary">{{ $experience['summary'] }}</p>
                    @endif
                </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
