<x-layouts.app title="Rapporten">
    <div class="mx-auto max-w-7xl px-6 py-12">
        <h1 class="text-3xl text-foreground-dark">Rapportages</h1>
        <p class="mt-2 text-sm text-text/60">Kies een rapportage. In elk rapportage kun je op een kolomkop klikken om te sorteren en met het zoekveld rijen filteren.</p>

        <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($reports as $report)
                <li>
                    <a
                        href="{{ $report['url'] }}"
                        class="group flex h-full flex-col rounded-md border border-accent bg-background-light p-5 shadow-sm transition hover:border-foreground-dark hover:shadow-md"
                    >
                        <h2 class="text-xl text-foreground-dark">{{ $report['title'] }}</h2>
                        <p class="mt-2 flex-1 text-sm text-text/60">{{ $report['description'] }}</p>
                        <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-foreground-dark">
                            Bekijk rapport
                            <svg class="size-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.17 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</x-layouts.app>
