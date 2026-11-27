@props([
    'label',
    'active' => false,
    'mobile' => false,
])

@php
    $panelId = 'nav-dropdown-'.\Illuminate\Support\Str::slug($label).($mobile ? '-mobile' : '');
    $isOpen = $mobile && $active;
@endphp

<li data-nav-dropdown @class(['relative' => ! $mobile])>
    <button
        type="button"
        data-nav-dropdown-toggle
        aria-controls="{{ $panelId }}"
        aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
        @class([
            'group flex items-center gap-1',
            'min-h-11 w-full justify-between rounded-md px-3 hover:bg-background-dark' => $mobile,
            'border-b-2 py-1' => ! $mobile,
            'font-semibold text-foreground-dark' => $active && $mobile,
            'border-foreground-dark text-foreground-dark' => $active && ! $mobile,
            'border-transparent hover:text-foreground-dark' => ! $active,
        ])
    >
        {{ $label }}
        <svg class="size-4 transition group-aria-expanded:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
        </svg>
    </button>

    <ul
        id="{{ $panelId }}"
        @if (! $isOpen) hidden @endif
        @class([
            'mt-1 flex flex-col gap-1 pl-4' => $mobile,
            'absolute right-0 z-20 mt-2 flex w-48 flex-col rounded-md border border-accent bg-background-light p-1 shadow-md' => ! $mobile,
        ])
    >
        {{ $slot }}
    </ul>
</li>
