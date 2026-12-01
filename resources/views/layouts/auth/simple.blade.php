<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:wght@400;600&family=Young+Serif&display=swap" rel="stylesheet">
        @include('partials.head')
    </head>
    <body class="auth-page antialiased">
        <div class="auth-layout">
            <aside class="auth-visual" aria-label="RentDirect for the FUTA community">
                <a class="brand auth-brand" href="{{ route('home') }}" wire:navigate>rent<span>direct</span></a>
                <img
                    class="auth-photo"
                    src="{{ asset('images/federal-university-of-technology-akure-ondo-state-2.jpg') }}"
                    alt="The entrance sign at the Federal University of Technology Akure"
                    width="1920"
                    height="1436"
                    fetchpriority="high"
                >
                <div class="auth-visual-caption">
                    <p class="auth-visual-title">Student housing, direct.</p>
                    <p>Find a home around FUTA with clear rent and no caretaker middlemen.</p>
                    <p class="auth-photo-credit">
                        Campus photo by <a href="https://commons.wikimedia.org/wiki/File:Federal_University_of_Technology,_Akure,_Ondo_State_2.jpg">Favouridowu</a>,
                        <a href="https://creativecommons.org/licenses/by-sa/4.0">CC BY-SA 4.0</a>.
                    </p>
                </div>
            </aside>

            <main class="auth-main">
                <header class="auth-topbar">
                    <a class="brand auth-mobile-brand" href="{{ route('home') }}" wire:navigate>rent<span>direct</span></a>
                    <a class="auth-return-link" href="{{ route('home') }}" wire:navigate>Return to homes</a>
                </header>
                <div class="auth-form-shell">
                    {{ $slot }}
                </div>
            </main>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
