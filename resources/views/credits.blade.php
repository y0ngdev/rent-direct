<x-layouts::public :title="__('Photo credits')">
    <div class="mx-auto w-full max-w-3xl space-y-6 px-5 py-8">
        <flux:heading size="xl" level="1">{{ __('Photo credits') }}</flux:heading>
        <flux:text>{{ __('The photographs on the home page and in the demo listings were taken elsewhere in Nigeria and in Ghana. They are shared on Wikimedia Commons under the licences below, and cropped to fit the page.') }}</flux:text>

        <ul class="space-y-3">
            @foreach ($photoCredits as $photo)
                <li>
                    <flux:text>
                        <flux:link :href="$photo['page']">{{ $photo['title'] }}</flux:link>
                        {{ __('by :creator,', ['creator' => $photo['creator']]) }}
                        <flux:link :href="$photo['licenseUrl']">{{ $photo['license'] }}</flux:link>
                    </flux:text>
                </li>
            @endforeach
        </ul>
    </div>
</x-layouts::public>
