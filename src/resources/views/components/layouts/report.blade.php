@props([
    'title',
    'description' => null,
    'reports' => [],
])

<x-layouts.app :title="$title.' - Rapporten'">
    <div class="mx-auto max-w-7xl px-6 py-12">
        <a href="{{ route('reports') }}" class="inline-flex items-center gap-1 text-sm text-text/60 hover:text-foreground-dark">
            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1-.02 1.06L8.83 10l3.94 3.71a.75.75 0 1 1-1.04 1.08l-4.5-4.25a.75.75 0 0 1 0-1.08l4.5-4.25a.75.75 0 0 1 1.06.02Z" clip-rule="evenodd" />
            </svg>
            Alle rapporten
        </a>

        <h1 class="mt-2 text-3xl text-foreground-dark">{{ $title }}</h1>
        @if ($description)
            <p class="mt-2 text-sm text-text/60">{{ $description }}</p>
        @endif

        @if (count($reports) > 0)
            <nav class="mt-6 border-b border-accent" aria-label="Rapporten">
                <ul class="-mb-px flex gap-6 overflow-x-auto text-sm">
                    @foreach ($reports as $reportLink)
                        <li>
                            <a
                                href="{{ $reportLink['url'] }}"
                                @if ($reportLink['isActive']) aria-current="page" @endif
                                @class([
                                    'inline-block border-b-2 py-2 whitespace-nowrap',
                                    'border-foreground-dark font-semibold text-foreground-dark' => $reportLink['isActive'],
                                    'border-transparent hover:border-accent hover:text-foreground-dark' => ! $reportLink['isActive'],
                                ])
                            >{{ $reportLink['title'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endif

        <div class="mt-8">
            {{ $slot }}
        </div>
    </div>
</x-layouts.app>
