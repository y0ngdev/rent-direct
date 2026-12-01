<header {{ $attributes->class('mx-auto flex w-full flex-wrap items-center justify-between gap-4 px-5 py-4') }}>
    <a class="brand" href="{{ route('home') }}" aria-label="RentDirect FUTA home">rent<span>direct</span></a>

    <nav class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm" aria-label="{{ __('Main navigation') }}">
        <a class="hover:text-accent-content" href="{{ route('listings.index') }}">{{ __('Find a home') }}</a>

        {{ $slot }}

        @auth
            <a class="hover:text-accent-content" href="{{ route('messages.index') }}">{{ __('Messages') }}</a>
            <flux:button size="sm" variant="primary" :href="route('dashboard')">{{ __('Dashboard') }}</flux:button>
        @else
            <a class="hover:text-accent-content" href="{{ route('login') }}">{{ __('Log in') }}</a>
            <flux:button size="sm" variant="primary" :href="route('register')">{{ __('Sign up') }}</flux:button>
        @endauth
    </nav>
</header>
