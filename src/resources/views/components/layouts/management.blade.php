@props([
    'title',
    'description' => null,
    'backUrl' => null,
    'backLabel' => null,
])

<x-layouts.app :title="$title.' - Beheer'">
    <div class="mx-auto max-w-7xl px-6 py-12">
        @if ($backUrl)
            <a href="{{ $backUrl }}" class="inline-flex items-center gap-1 text-sm text-text/60 hover:text-foreground-dark">
                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1-.02 1.06L8.83 10l3.94 3.71a.75.75 0 1 1-1.04 1.08l-4.5-4.25a.75.75 0 0 1 0-1.08l4.5-4.25a.75.75 0 0 1 1.06.02Z" clip-rule="evenodd" />
                </svg>
                {{ $backLabel }}
            </a>
        @endif

        <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl text-foreground-dark">{{ $title }}</h1>
                @if ($description)
                    <p class="mt-2 text-sm text-text/60">{{ $description }}</p>
                @endif
            </div>

            @isset($actions)
                <div class="flex flex-wrap gap-2">
                    {{ $actions }}
                </div>
            @endisset
        </div>

        @if (session('status'))
            <p role="status" class="mt-6 rounded-md border border-foreground-dark/30 bg-foreground-dark/10 px-4 py-2 text-sm text-foreground-dark">
                {{ session('status') }}
            </p>
        @endif

        @error('product')
            <p role="alert" class="mt-6 rounded-md border border-red-700/30 bg-red-50 px-4 py-2 text-sm text-red-700">{{ $message }}</p>
        @enderror

        <div class="mt-8">
            {{ $slot }}
        </div>
    </div>
</x-layouts.app>
