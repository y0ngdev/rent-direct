<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.public-head')
    </head>
    <body class="rd-app rd-public min-h-screen antialiased">
        {{-- A page that places the header inside its own layout passes :show-header="false". --}}
        @if ($showHeader ?? true)
            <x-public-header class="max-w-6xl" />
        @endif

        <main>
            {{ $slot }}
        </main>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
