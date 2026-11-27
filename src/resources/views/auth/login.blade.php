@php
    $inputClasses = 'w-full rounded-md border bg-background-light px-3 py-2 text-sm focus:border-foreground-dark focus:ring-2 focus:ring-foreground-dark/20 focus:outline-none';
@endphp

<x-layouts.app title="Inloggen">
    <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center px-6 py-16">
        <h1 class="text-3xl text-foreground-dark">Inloggen</h1>
        <p class="mt-2 text-sm text-text/60">Log in met je e-mailadres en wachtwoord.</p>

        <form method="POST" action="{{ route('login') }}" novalidate class="mt-8 flex flex-col gap-5 rounded-md border border-accent bg-background-light p-6 shadow-sm">
            @csrf

            <div class="flex flex-col gap-1">
                <label for="email" class="text-sm font-semibold">E-mailadres</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    required
                    autofocus
                    autocomplete="username"
                    value="{{ old('email') }}"
                    @class([$inputClasses, 'border-red-700' => $errors->has('email'), 'border-accent' => ! $errors->has('email')])
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                >
                @error('email')
                    <p id="email-error" class="text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="password" class="text-sm font-semibold">Wachtwoord</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    @class([$inputClasses, 'border-red-700' => $errors->has('password'), 'border-accent' => ! $errors->has('password')])
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                >
                @error('password')
                    <p id="password-error" class="text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <label for="remember" class="inline-flex items-center gap-2 text-sm">
                <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember')) class="size-4 rounded border-accent accent-foreground-dark">
                Ingelogd blijven
            </label>

            <button type="submit" class="rounded-md bg-foreground-dark px-4 py-2 text-sm font-semibold text-background-light hover:bg-foreground-dark/90">
                Inloggen
            </button>
        </form>
    </div>
</x-layouts.app>
