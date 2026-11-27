@props([
    'user',
    'mobile' => false,
])

@php
    /** @var \App\Models\User $user */
    $panelId = 'profile-menu'.($mobile ? '-mobile' : '');
    $initials = \Illuminate\Support\Str::of($user->name)
        ->explode(' ')
        ->filter()
        ->take(2)
        ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
@endphp

{{-- Opened and closed by navigation.js, like the other navigation dropdowns. --}}
<li data-nav-dropdown @class(['relative' => ! $mobile])>
    <button
        type="button"
        data-nav-dropdown-toggle
        aria-controls="{{ $panelId }}"
        aria-expanded="false"
        @class([
            'group flex items-center gap-2 rounded-full text-foreground-dark',
            'hover:ring-2 hover:ring-foreground-dark/30 focus-visible:ring-2 focus-visible:ring-foreground-dark/50 focus-visible:outline-none aria-expanded:ring-2 aria-expanded:ring-foreground-dark/50' => ! $mobile,
            'min-h-11 w-full justify-between rounded-md px-3 hover:bg-background-dark' => $mobile,
        ])
    >
        <span class="flex items-center gap-2">
            <span class="inline-flex size-8 items-center justify-center rounded-full bg-foreground-dark text-xs font-semibold text-background-light" aria-hidden="true">{{ $initials }}</span>
            @if ($mobile)
                <span>{{ $user->name }}</span>
            @else
                <span class="sr-only">Account van {{ $user->name }}</span>
            @endif
        </span>
        @if ($mobile)
            <svg class="size-4 transition group-aria-expanded:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
            </svg>
        @endif
    </button>

    <div
        id="{{ $panelId }}"
        hidden
        @class([
            'mt-1 rounded-md bg-background-dark p-4 text-left' => $mobile,
            'absolute right-0 z-20 mt-2 w-72 rounded-md border border-accent bg-background-light p-4 text-left shadow-md' => ! $mobile,
        ])
    >
        <div class="flex items-center gap-3">
            <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-foreground-dark text-sm font-semibold text-background-light" aria-hidden="true">{{ $initials }}</span>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-text">{{ $user->name }}</p>
                <p class="truncate text-xs font-normal text-text/60">{{ $user->email }}</p>
            </div>
        </div>

        <dl class="mt-4 grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 border-t border-accent pt-3 text-xs font-normal">
            <dt class="text-text/60">Rol</dt>
            <dd>
                @if ($user->role)
                    <span class="inline-flex rounded-full bg-foreground-dark/10 px-2 py-0.5 font-semibold text-foreground-dark">{{ $user->role->label() }}</span>
                @else
                    <span class="text-text/60">Geen rol</span>
                @endif
            </dd>

            <dt class="text-text/60">Account sinds</dt>
            <dd class="tabular-nums text-text">{{ $user->created_at?->format('d-m-Y') ?? '—' }}</dd>
        </dl>
    </div>
</li>
