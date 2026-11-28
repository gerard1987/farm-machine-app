@php
    $links = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'farm-machine', 'label' => 'Boerderijautomaat'],
        ['route' => 'products', 'label' => 'Producten'],
        ['route' => 'about', 'label' => 'Over ons'],
        ['route' => 'contact', 'label' => 'Contact'],
    ];

    // Only the management parts the user is allowed to use are shown; see the gates in AppServiceProvider.
    $managementLinks = collect([
        ['href' => route('management.products.index'), 'label' => 'Producten', 'active' => request()->routeIs('management.products.*'), 'ability' => 'access-admin'],
        ['href' => route('inventory'), 'label' => 'Inventaris', 'active' => request()->routeIs('inventory*'), 'ability' => 'access-management'],
        ['href' => route('reports'), 'label' => 'Rapportages', 'active' => request()->routeIs('reports*'), 'ability' => 'access-admin'],
    ])->filter(fn (array $managementLink): bool => \Illuminate\Support\Facades\Gate::allows($managementLink['ability']));

    $isManagementActive = $managementLinks->contains('active', true);

    $authButtonClasses = 'rounded-md border border-foreground-dark px-5 py-1.5 text-xs font-semibold uppercase tracking-wide text-foreground-dark hover:bg-foreground-dark hover:text-background-light';
    $mobileAuthButtonClasses = 'flex min-h-11 items-center justify-center rounded-md border border-foreground-dark text-xs font-semibold uppercase tracking-wide text-foreground-dark hover:bg-foreground-dark hover:text-background-light';
@endphp

<x-navbar>
    @foreach ($links as $link)
        <x-nav-item :href="route($link['route'])" :active="request()->routeIs($link['route'])">{{ $link['label'] }}</x-nav-item>
    @endforeach

    <x-slot:actions>
        @auth
            @if ($managementLinks->isNotEmpty())
                <x-nav-dropdown label="Beheer" :active="$isManagementActive">
                    @foreach ($managementLinks as $managementLink)
                        <x-nav-item :href="$managementLink['href']" :active="$managementLink['active']" mobile>{{ $managementLink['label'] }}</x-nav-item>
                    @endforeach
                </x-nav-dropdown>
            @endif

            <x-profile-dropdown :user="auth()->user()" />

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="{{ $authButtonClasses }}">Uitloggen</button>
                </form>
            </li>
        @else
            <li>
                <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif class="{{ $authButtonClasses }}">
                    Inloggen
                </a>
            </li>
        @endauth
    </x-slot:actions>

    <x-slot:mobile-slot>
        @foreach ($links as $link)
            <x-nav-item :href="route($link['route'])" :active="request()->routeIs($link['route'])" mobile>{{ $link['label'] }}</x-nav-item>
        @endforeach

        @if ($managementLinks->isNotEmpty())
            <x-nav-dropdown label="Beheer" :active="$isManagementActive" mobile>
                @foreach ($managementLinks as $managementLink)
                    <x-nav-item :href="$managementLink['href']" :active="$managementLink['active']" mobile>{{ $managementLink['label'] }}</x-nav-item>
                @endforeach
            </x-nav-dropdown>
        @endif

        @auth
            <x-profile-dropdown :user="auth()->user()" mobile />
        @endauth

        <li class="mt-2 px-3">
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="{{ $mobileAuthButtonClasses }} w-full">Uitloggen</button>
                </form>
            @else
                <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif class="{{ $mobileAuthButtonClasses }}">
                    Inloggen
                </a>
            @endauth
        </li>
    </x-slot:mobile-slot>
</x-navbar>
