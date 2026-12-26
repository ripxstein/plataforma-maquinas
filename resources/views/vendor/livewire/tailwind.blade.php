@php
if (! isset($scrollTo)) {
    $scrollTo = 'body';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
    JS
    : '';
@endphp

<div>
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Navegación de paginación" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            {{-- Vista móvil --}}
            <div class="flex flex-col gap-2.5 sm:hidden">
                <p class="m-0 text-center text-sm text-[#4a627d]">
                    Mostrando
                    <span class="font-semibold text-[#103b73]">{{ $paginator->firstItem() }}</span>
                    a
                    <span class="font-semibold text-[#103b73]">{{ $paginator->lastItem() }}</span>
                    de
                    <span class="font-semibold text-[#103b73]">{{ $paginator->total() }}</span>
                    resultados
                </p>

                <div class="flex items-center justify-between gap-2">
                    @if ($paginator->onFirstPage())
                        <span
                            aria-disabled="true"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-[#d9e6f5] bg-[#f8fbff] px-4 py-2 text-sm font-semibold text-[#9aa8b8] cursor-not-allowed"
                        >
                            &laquo; Anterior
                        </span>
                    @else
                        <button
                            type="button"
                            wire:click="previousPage('{{ $paginator->getPageName() }}')"
                            x-on:click="{{ $scrollIntoViewJsSnippet }}"
                            wire:loading.attr="disabled"
                            dusk="previousPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}.before"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-[#c7d9ee] bg-white px-4 py-2 text-sm font-semibold text-[#103b73] transition hover:border-[#1e5aa8] hover:bg-[#edf6ff] hover:text-[#1e5aa8]"
                        >
                            &laquo; Anterior
                        </button>
                    @endif

                    @if ($paginator->hasMorePages())
                        <button
                            type="button"
                            wire:click="nextPage('{{ $paginator->getPageName() }}')"
                            x-on:click="{{ $scrollIntoViewJsSnippet }}"
                            wire:loading.attr="disabled"
                            dusk="nextPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}.before"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-[#c7d9ee] bg-white px-4 py-2 text-sm font-semibold text-[#103b73] transition hover:border-[#1e5aa8] hover:bg-[#edf6ff] hover:text-[#1e5aa8]"
                        >
                            Siguiente &raquo;
                        </button>
                    @else
                        <span
                            aria-disabled="true"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-[#d9e6f5] bg-[#f8fbff] px-4 py-2 text-sm font-semibold text-[#9aa8b8] cursor-not-allowed"
                        >
                            Siguiente &raquo;
                        </span>
                    @endif
                </div>
            </div>

            {{-- Vista escritorio / tablet --}}
            <div class="hidden sm:flex sm:flex-1 sm:flex-wrap sm:items-center sm:justify-between sm:gap-3">
                <div>
                    <p class="m-0 text-sm leading-5 text-[#4a627d]">
                        Mostrando
                        <span class="font-semibold text-[#103b73]">{{ $paginator->firstItem() }}</span>
                        a
                        <span class="font-semibold text-[#103b73]">{{ $paginator->lastItem() }}</span>
                        de
                        <span class="font-semibold text-[#103b73]">{{ $paginator->total() }}</span>
                        resultados
                    </p>
                </div>

                <div>
                    <span class="relative z-0 inline-flex items-stretch rounded-xl shadow-sm">
                        {{-- Página anterior --}}
                        @if ($paginator->onFirstPage())
                            <span
                                aria-disabled="true"
                                aria-label="Página anterior"
                                class="inline-flex min-h-[44px] min-w-[42px] items-center justify-center rounded-l-xl border border-[#d9e6f5] bg-[#f8fbff] px-2.5 text-sm font-semibold text-[#9aa8b8] cursor-not-allowed"
                            >
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        @else
                            <button
                                type="button"
                                wire:click="previousPage('{{ $paginator->getPageName() }}')"
                                x-on:click="{{ $scrollIntoViewJsSnippet }}"
                                wire:loading.attr="disabled"
                                dusk="previousPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}.after"
                                aria-label="Página anterior"
                                class="inline-flex min-h-[44px] min-w-[42px] items-center justify-center rounded-l-xl border border-[#c7d9ee] bg-white px-2.5 text-sm font-semibold text-[#103b73] transition hover:z-10 hover:border-[#1e5aa8] hover:bg-[#edf6ff] hover:text-[#1e5aa8] focus:z-10"
                            >
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        @endif

                        {{-- Números de página --}}
                        @foreach ($elements as $element)
                            @if (is_string($element))
                                <span
                                    aria-disabled="true"
                                    class="-ml-px inline-flex min-h-[44px] min-w-[42px] items-center justify-center border border-[#c7d9ee] bg-white px-3 text-sm font-semibold text-[#6b7a8c] cursor-default"
                                >
                                    {{ $element }}
                                </span>
                            @endif

                            @if (is_array($element))
                                @foreach ($element as $page => $url)
                                    <span wire:key="paginator-{{ $paginator->getPageName() }}-page{{ $page }}" class="inline-flex">
                                        @if ($page == $paginator->currentPage())
                                            <span
                                                aria-current="page"
                                                class="relative z-10 -ml-px inline-flex min-h-[44px] min-w-[42px] items-center justify-center border border-[#1e5aa8] bg-[#1e5aa8] px-3.5 text-sm font-bold text-white cursor-default"
                                            >
                                                {{ $page }}
                                            </span>
                                        @else
                                            <button
                                                type="button"
                                                wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                                x-on:click="{{ $scrollIntoViewJsSnippet }}"
                                                wire:loading.attr="disabled"
                                                aria-label="Ir a la página {{ $page }}"
                                                class="-ml-px inline-flex min-h-[44px] min-w-[42px] items-center justify-center border border-[#c7d9ee] bg-white px-3.5 text-sm font-semibold text-[#103b73] transition hover:z-10 hover:border-[#1e5aa8] hover:bg-[#edf6ff] hover:text-[#1e5aa8] focus:z-10"
                                            >
                                                {{ $page }}
                                            </button>
                                        @endif
                                    </span>
                                @endforeach
                            @endif
                        @endforeach

                        {{-- Página siguiente --}}
                        @if ($paginator->hasMorePages())
                            <button
                                type="button"
                                wire:click="nextPage('{{ $paginator->getPageName() }}')"
                                x-on:click="{{ $scrollIntoViewJsSnippet }}"
                                wire:loading.attr="disabled"
                                dusk="nextPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}.after"
                                aria-label="Página siguiente"
                                class="-ml-px inline-flex min-h-[44px] min-w-[42px] items-center justify-center rounded-r-xl border border-[#c7d9ee] bg-white px-2.5 text-sm font-semibold text-[#103b73] transition hover:z-10 hover:border-[#1e5aa8] hover:bg-[#edf6ff] hover:text-[#1e5aa8] focus:z-10"
                            >
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        @else
                            <span
                                aria-disabled="true"
                                aria-label="Página siguiente"
                                class="-ml-px inline-flex min-h-[44px] min-w-[42px] items-center justify-center rounded-r-xl border border-[#d9e6f5] bg-[#f8fbff] px-2.5 text-sm font-semibold text-[#9aa8b8] cursor-not-allowed"
                            >
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        @endif
                    </span>
                </div>
            </div>
        </nav>
    @endif
</div>
