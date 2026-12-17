@if ($skills->isNotEmpty())
<section class="section" id="tech-stack" aria-labelledby="tech-stack-title">
    <div class="section-inner">
        <header data-reveal>
            <p class="section-label"><span aria-hidden="true">&gt;_ </span>tech stack</p>
            <h2 class="section-title" id="tech-stack-title">Alat yang saya pakai.</h2>
            <p class="section-intro">Dari desain sampai kode, untuk web, mobile, dan AI.</p>
        </header>

        <ul class="skill-grid" aria-labelledby="tech-stack-title">
            @foreach ($skills as $skill)
            <li class="skill-tile" data-reveal style="--i: {{ $loop->index % 6 }}">{{ $skill->name }}</li>
            @endforeach
        </ul>
    </div>
</section>
@endif
