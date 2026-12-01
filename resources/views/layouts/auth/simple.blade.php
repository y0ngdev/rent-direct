<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.public-head')
    </head>
    <body class="rd-app rd-public min-h-screen antialiased">
        <div class="auth-layout">
            <aside class="auth-visual" aria-label="RentDirect for the FUTA community">
                {{-- Links to the home page load in full so its scroll effects start. --}}
                <a class="brand px-5 py-4" href="{{ route('home') }}">rent<span>direct</span></a>
                <img
                    class="auth-photo"
                    src="{{ asset('images/federal-university-of-technology-akure-ondo-state-2.jpg') }}"
                    alt="The entrance sign at the Federal University of Technology Akure"
                    width="1920"
                    height="1436"
                    fetchpriority="high"
                >
                <div class="auth-visual-caption space-y-1 bg-accent p-5 text-accent-foreground">
                    <p class="auth-visual-title">{{ __('Student housing, direct.') }}</p>
                    <p>{{ __('Find a home around FUTA with clear rent and no caretaker middlemen.') }}</p>
                    <p class="pt-3 text-sm [&_a]:underline [&_a]:underline-offset-3">
                        Campus photo by <a href="https://commons.wikimedia.org/wiki/File:Federal_University_of_Technology,_Akure,_Ondo_State_2.jpg">Favouridowu</a>,
                        <a href="https://creativecommons.org/licenses/by-sa/4.0">CC BY-SA 4.0</a>.
                    </p>
                </div>
            </aside>

            <main class="auth-main">
                <header class="flex items-center justify-between gap-4 px-5 py-4 text-sm">
                    <a class="brand min-[801px]:invisible" href="{{ route('home') }}">rent<span>direct</span></a>
                    <a class="hover:text-accent-content" href="{{ route('listings.index') }}">{{ __('Find a home') }}</a>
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
