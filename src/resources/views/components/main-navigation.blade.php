@php
    $links = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'farm-machine', 'label' => 'Boerderijautomaat'],
        ['route' => 'products', 'label' => 'Producten'],
        ['route' => 'about', 'label' => 'Over ons'],
        ['route' => 'contact', 'label' => 'Contact'],
    ];

    $managementLinks = [
        ['href' => route('management.products.index'), 'label' => 'Products', 'active' => request()->routeIs('management.products.*')],
        ['href' => route('inventory'), 'label' => 'Inventory', 'active' => request()->routeIs('inventory*')],
        ['href' => route('reports'), 'label' => 'Rapports', 'active' => request()->routeIs('reports*')],
    ];

    $isManagementActive = collect($managementLinks)->contains('active', true);
@endphp

<x-navbar>
    @foreach ($links as $link)
        <x-nav-item :href="route($link['route'])" :active="request()->routeIs($link['route'])">{{ $link['label'] }}</x-nav-item>
    @endforeach

    <x-slot:actions>
        <x-nav-dropdown label="Management" :active="$isManagementActive">
            @foreach ($managementLinks as $managementLink)
                <x-nav-item :href="$managementLink['href']" :active="$managementLink['active']" mobile>{{ $managementLink['label'] }}</x-nav-item>
            @endforeach
        </x-nav-dropdown>

        <li>
            <a href="#" class="rounded-md border border-foreground-dark px-5 py-1.5 text-xs font-semibold uppercase tracking-wide text-foreground-dark hover:bg-foreground-dark hover:text-background-light">
                Login
            </a>
        </li>
    </x-slot:actions>

    <x-slot:mobile-slot>
        @foreach ($links as $link)
            <x-nav-item :href="route($link['route'])" :active="request()->routeIs($link['route'])" mobile>{{ $link['label'] }}</x-nav-item>
        @endforeach

        <x-nav-dropdown label="Management" :active="$isManagementActive" mobile>
            @foreach ($managementLinks as $managementLink)
                <x-nav-item :href="$managementLink['href']" :active="$managementLink['active']" mobile>{{ $managementLink['label'] }}</x-nav-item>
            @endforeach
        </x-nav-dropdown>

        <li class="mt-2 px-3">
            <a href="#" class="flex min-h-11 items-center justify-center rounded-md border border-foreground-dark text-xs font-semibold uppercase tracking-wide text-foreground-dark hover:bg-foreground-dark hover:text-background-light">
                Login
            </a>
        </li>
    </x-slot:mobile-slot>
</x-navbar>
