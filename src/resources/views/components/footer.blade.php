<footer class="bg-footer text-footer-foreground">
    <div class="mx-auto grid max-w-6xl items-center gap-4 px-6 py-8 sm:grid-cols-3">
        <a href="{{ route('home') }}" class="text-xl font-bold">Logo</a>

        <nav aria-label="Footernavigatie">
            <ul class="flex gap-6 text-sm sm:justify-center">
                <li><a href="{{ route('home') }}" class="hover:underline">Home</a></li>
                <li><a href="{{ route('about') }}" class="hover:underline">Over ons</a></li>
                <li><a href="{{ route('contact') }}" class="hover:underline">Contact</a></li>
            </ul>
        </nav>

        <p class="text-sm sm:text-right">&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}</p>
    </div>
</footer>
