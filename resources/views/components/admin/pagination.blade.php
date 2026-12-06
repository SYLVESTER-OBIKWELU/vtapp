{{-- Livewire pagination: $items->links('components.admin.pagination') --}}
@if ($paginator->hasPages() || $paginator->total() > 0)
    @php $page = $paginator->getPageName(); @endphp
    <nav class="flex flex-col items-center justify-between gap-3 border-t border-line px-5 py-3.5 text-sm sm:flex-row" aria-label="Pagination">
        <p class="text-muted">
            Showing <span class="font-medium text-fg">{{ number_format($paginator->firstItem() ?? 0) }}</span>
            to <span class="font-medium text-fg">{{ number_format($paginator->lastItem() ?? 0) }}</span>
            of <span class="font-medium text-fg">{{ number_format($paginator->total()) }}</span>
        </p>
        @if ($paginator->hasPages())
            <div class="flex items-center gap-1">
                <button type="button" class="icon-btn" wire:click="previousPage('{{ $page }}')" wire:loading.attr="disabled" @disabled($paginator->onFirstPage()) aria-label="Previous page">
                    <i class="icon icon-chevron-left" aria-hidden="true"></i>
                </button>
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="px-2 text-subtle">…</span>
                    @endif
                    @if (is_array($element))
                        @foreach ($element as $n => $url)
                            <button type="button" wire:click="gotoPage({{ $n }}, '{{ $page }}')" wire:key="page-{{ $n }}"
                                @class(['min-w-8 h-8 rounded-md px-2 text-sm font-medium transition-colors', 'bg-accent text-white' => $n == $paginator->currentPage(), 'text-muted hover:bg-surface hover:text-fg' => $n != $paginator->currentPage()])
                                @if ($n == $paginator->currentPage()) aria-current="page" @endif>{{ $n }}</button>
                        @endforeach
                    @endif
                @endforeach
                <button type="button" class="icon-btn" wire:click="nextPage('{{ $page }}')" wire:loading.attr="disabled" @disabled(! $paginator->hasMorePages()) aria-label="Next page">
                    <i class="icon icon-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
        @endif
    </nav>
@endif
