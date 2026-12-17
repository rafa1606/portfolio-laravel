@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex gap-2 items-center justify-between">

        @if ($paginator->onFirstPage())
            <span class="inline-flex items-center px-4 py-2 text-sm font-medium text-muted-foreground bg-card border border-border cursor-not-allowed leading-5 rounded-md">
                Sebelumnya
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center px-4 py-2 text-sm font-medium text-foreground bg-card border border-border leading-5 rounded-md hover:text-foreground active:bg-muted transition ease-in-out duration-150 hover:bg-muted">
                Sebelumnya
            </a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center px-4 py-2 text-sm font-medium text-foreground bg-card border border-border leading-5 rounded-md hover:text-foreground active:bg-muted transition ease-in-out duration-150 hover:bg-muted">
                Berikutnya
            </a>
        @else
            <span class="inline-flex items-center px-4 py-2 text-sm font-medium text-muted-foreground bg-card border border-border cursor-not-allowed leading-5 rounded-md">
                Berikutnya
            </span>
        @endif

    </nav>
@endif
