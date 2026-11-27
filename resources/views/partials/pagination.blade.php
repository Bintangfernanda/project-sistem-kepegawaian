@if ($paginator->hasPages())
    <div class="pagination-wrap">
        <div class="text-muted" style="font-size:13px;">
            Menampilkan {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }} data
        </div>

        <nav aria-label="Navigasi halaman">
            @if ($paginator->onFirstPage())
                <span class="btn btn-secondary btn-sm" style="opacity:0.5; pointer-events:none;">&laquo; Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-secondary btn-sm">&laquo; Sebelumnya</a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page === $paginator->currentPage())
                    <span class="btn btn-primary btn-sm">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="btn btn-secondary btn-sm">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-secondary btn-sm">Berikutnya &raquo;</a>
            @else
                <span class="btn btn-secondary btn-sm" style="opacity:0.5; pointer-events:none;">Berikutnya &raquo;</span>
            @endif
        </nav>
    </div>
@endif
