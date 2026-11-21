<header class="border-b border-accent bg-background-light">
    <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-4" aria-label="Hoofdnavigatie">
        <a href="{{ route('home') }}" class="text-xl font-bold text-foreground-dark">Logo</a>

        <ul class="flex flex-wrap items-center gap-6 text-sm font-medium">
            <li><a href="{{ route('home') }}" class="hover:text-foreground-dark">Home</a></li>
            <li><a href="{{ route('farm-machine') }}" class="hover:text-foreground-dark">Boerderijautomaat</a></li>
            <li><a href="{{ route('products') }}" class="hover:text-foreground-dark">Producten</a></li>
            <li><a href="{{ route('about') }}" class="hover:text-foreground-dark">Over ons</a></li>
            <li><a href="{{ route('contact') }}" class="hover:text-foreground-dark">Contact</a></li>
        </ul>

        <div class="flex items-center gap-4 text-sm font-medium">
            <div class="group relative">
                <button type="button" class="flex items-center gap-1 hover:text-foreground-dark" aria-haspopup="true">
                    Management
                    <svg class="size-4 transition group-hover:rotate-180 group-focus-within:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div class="invisible absolute right-0 z-10 w-44 pt-2 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                    <ul class="overflow-hidden rounded-md border border-accent bg-background-light shadow-md">
                        <li><a href="{{ route('inventory') }}" class="block px-4 py-2 hover:bg-background-dark hover:text-foreground-dark">Inventory</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-background-dark hover:text-foreground-dark">Rapports</a></li>
                    </ul>
                </div>
            </div>

            <a href="#" class="rounded-md border border-foreground-dark px-5 py-1.5 text-xs font-semibold uppercase tracking-wide text-foreground-dark hover:bg-foreground-dark hover:text-background-light">
                Login
            </a>
        </div>
    </nav>
</header>
