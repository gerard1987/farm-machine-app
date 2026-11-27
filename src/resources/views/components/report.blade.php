<section
    data-report
    aria-labelledby="{{ $id }}-title"
    {{ $attributes->class('overflow-hidden rounded-md border border-accent bg-background-light shadow-sm') }}
>
    <header class="flex flex-col gap-4 border-b border-accent p-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 id="{{ $id }}-title" @class(['text-xl text-foreground-dark', 'sr-only' => ! $isTitleVisible])>{{ $title }}</h2>
            @if ($description)
                <p class="mt-1 text-sm text-text/60">{{ $description }}</p>
            @endif
        </div>

        <div data-report-search-wrapper hidden class="sm:w-64">
            <label for="{{ $id }}-search" class="sr-only">Zoeken in {{ $title }}</label>
            <div class="relative">
                <svg class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-text/40" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.45 4.39l3.08 3.08a.75.75 0 1 1-1.06 1.06l-3.08-3.08A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
                </svg>
                <input
                    id="{{ $id }}-search"
                    type="search"
                    data-report-search
                    placeholder="Zoeken…"
                    autocomplete="off"
                    aria-controls="{{ $id }}-table"
                    class="w-full rounded-md border border-accent bg-background-light py-1.5 pr-3 pl-9 text-sm placeholder:text-text/40 focus:border-foreground-dark focus:ring-2 focus:ring-foreground-dark/20 focus:outline-none"
                >
            </div>
        </div>
    </header>

    <div class="max-h-[32rem] overflow-auto">
        <table id="{{ $id }}-table" class="w-full border-collapse text-left text-sm">
            <caption class="sr-only">{{ $title }}</caption>

            <thead class="sticky top-0 z-10 bg-background-dark text-xs font-semibold tracking-wide text-text/70 uppercase shadow-[inset_0_-1px_0] shadow-accent">
                <tr>
                    @foreach ($columns as $column)
                        <th
                            scope="col"
                            @if ($column['isSortable'])
                                aria-sort="none"
                                data-sort-type="{{ $column['type'] }}"
                            @endif
                            @class(['group/sort px-4 py-3 whitespace-nowrap', 'text-right' => $isNumeric($column) || $column['type'] === 'actions'])
                        >
                            @if ($column['isSortable'])
                                <button
                                    type="button"
                                    data-report-sort
                                    @class([
                                        'inline-flex items-center gap-1.5 rounded uppercase hover:text-foreground-dark focus-visible:ring-2 focus-visible:ring-foreground-dark/40 focus-visible:outline-none',
                                        'group-aria-[sort=ascending]/sort:text-foreground-dark group-aria-[sort=descending]/sort:text-foreground-dark',
                                        'flex-row-reverse' => $isNumeric($column),
                                    ])
                                >
                                    {{ $column['label'] }}
                                    <svg class="size-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path class="opacity-30 group-aria-[sort=ascending]/sort:opacity-100 group-aria-[sort=descending]/sort:opacity-0" d="M10 3 5.5 8.5h9L10 3Z" />
                                        <path class="opacity-30 group-aria-[sort=descending]/sort:opacity-100 group-aria-[sort=ascending]/sort:opacity-0" d="M10 17l4.5-5.5h-9L10 17Z" />
                                    </svg>
                                </button>
                            @else
                                <span class="sr-only">{{ $column['label'] }}</span>
                            @endif
                        </th>
                    @endforeach
                </tr>
            </thead>

            <tbody data-report-body class="divide-y divide-accent/50">
                @foreach ($rows as $row)
                    <tr data-report-row class="transition-colors hover:bg-background-dark">
                        @foreach ($columns as $column)
                            @if ($column['type'] === 'actions')
                                <td data-report-search-exclude class="px-4 py-2.5 text-right whitespace-nowrap">
                                    <span class="inline-flex gap-3">
                                        @foreach ($actions($row, $column) as $action)
                                            <a href="{{ $action['url'] }}" class="text-xs font-semibold text-foreground-dark hover:underline">{{ $action['label'] }}</a>
                                        @endforeach
                                    </span>
                                </td>
                            @else
                                <td
                                    data-sort-value="{{ $sortValue($row, $column) }}"
                                    @class(['px-4 py-2.5', 'text-right tabular-nums whitespace-nowrap' => $isNumeric($column), 'whitespace-nowrap tabular-nums' => $column['type'] === 'date'])
                                >
                                    @if ($linkUrl($row, $column))
                                        <a href="{{ $linkUrl($row, $column) }}" class="font-medium text-foreground-dark hover:underline">{{ $displayValue($row, $column) }}</a>
                                    @else
                                        {{ $displayValue($row, $column) }}
                                    @endif
                                </td>
                            @endif
                        @endforeach
                    </tr>
                @endforeach

                <tr data-report-empty @if (count($rows) > 0) hidden @endif>
                    <td colspan="{{ count($columns) }}" class="px-4 py-8 text-center text-sm text-text/60">
                        <span data-report-empty-message>{{ $emptyMessage }}</span>
                        <span data-report-no-results hidden>Geen resultaten voor deze zoekopdracht.</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <footer class="border-t border-accent px-4 py-2 text-xs text-text/60">
        <p data-report-count aria-live="polite" data-total="{{ count($rows) }}">
            {{ count($rows) }} {{ count($rows) === 1 ? 'rij' : 'rijen' }}
        </p>
    </footer>
</section>
