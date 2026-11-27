@props(['label' => 'Hoofdnavigatie'])

<header class="border-b border-accent bg-background-light">
    <nav data-navigation class="mx-auto max-w-6xl px-6" aria-label="{{ $label }}">
        <div class="flex h-16 items-center justify-between gap-6">
            <x-logo />

            <ul class="hidden items-center gap-6 text-sm font-medium lg:flex">
                {{ $slot }}
            </ul>

            @isset($actions)
                <ul class="hidden items-center gap-4 text-sm font-medium lg:flex">
                    {{ $actions }}
                </ul>
            @endisset

            <button
                type="button"
                data-navigation-toggle
                aria-controls="mobile-navigation"
                aria-expanded="false"
                class="group inline-flex size-11 items-center justify-center rounded-md text-foreground-dark hover:bg-background-dark lg:hidden"
            >
                <span class="sr-only">Menu</span>
                <svg class="size-6 group-aria-expanded:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg class="hidden size-6 group-aria-expanded:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <div id="mobile-navigation" data-navigation-panel hidden class="border-t border-accent py-3 lg:hidden">
            <ul class="flex flex-col gap-1 text-sm font-medium">
                {{ $mobileSlot ?? $slot }}
            </ul>
        </div>
    </nav>
</header>
