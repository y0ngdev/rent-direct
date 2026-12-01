<x-layouts::public
    :title="__('Student housing, direct')"
    description="Find student housing around FUTA and connect directly with landlords. Clear rents, verified details, no caretaker middlemen."
    :show-header="false"
>
    <div class="site-layout">
        <div class="content-column">
            <x-public-header class="max-w-3xl">
                <a class="hover:text-accent-content max-sm:hidden" href="#how-it-works">{{ __('How it works') }}</a>
                <a class="hover:text-accent-content max-sm:hidden" href="#trust">{{ __('Trust') }}</a>
            </x-public-header>

            <section class="hero-section mx-auto flex w-full max-w-3xl flex-col justify-center space-y-6 px-5 py-14" aria-labelledby="hero-title">
                <div class="space-y-3" data-reveal>
                    <flux:heading level="1" id="hero-title" class="hero-title">{{ __('Find a home.') }}<br>{{ __('Deal direct.') }}</flux:heading>
                    <flux:text size="lg" class="max-w-md">{{ __('RentDirect connects FUTA students with landlords around Akure, with clear rent and no caretaker middlemen.') }}</flux:text>
                </div>

                <form class="grid gap-4 sm:grid-cols-2" method="GET" action="{{ route('listings.index') }}">
                    <flux:select name="area" :label="__('Area')">
                        <flux:select.option value="">{{ __('All areas') }}</flux:select.option>
                        @foreach ($areas as $area)
                            <flux:select.option :value="$area->value">{{ $area->label() }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <flux:select name="type" :label="__('Home type')">
                        <flux:select.option value="">{{ __('Any type') }}</flux:select.option>
                        @foreach ($types as $type)
                            <flux:select.option :value="$type->value">{{ $type->label() }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <flux:input name="budget" :label="__('Max rent per year (₦)')" type="number" min="0" inputmode="numeric" placeholder="120000" />

                    <flux:button type="submit" variant="primary" icon="magnifying-glass" class="self-end">{{ __('Search homes') }}</flux:button>
                </form>

                <div>
                    <flux:link :href="route('listings.index')">{{ __('Browse all homes on the map') }} →</flux:link>
                </div>
            </section>

            <section id="homes" class="mx-auto w-full max-w-3xl space-y-6 px-5 py-14" data-picture="futa-sign" aria-labelledby="homes-title">
                <div class="space-y-1" data-reveal>
                    <flux:heading size="xl" level="2" id="homes-title">{{ __('Homes near FUTA') }}</flux:heading>
                    <flux:text>{{ __('Compare the details first. Reach out to the owner directly when a place feels right.') }}</flux:text>
                </div>

                @if ($listings->isEmpty())
                    <flux:callout icon="bell">
                        <flux:callout.heading>{{ __('No homes are listed yet') }}</flux:callout.heading>
                        <flux:callout.text>{{ __('Create a student account and save an alert to hear about the first one.') }}</flux:callout.text>
                    </flux:callout>
                @else
                    <ul class="grid gap-6 sm:grid-cols-2">
                        @foreach ($listings as $listing)
                            <li data-reveal>
                                <x-listing-card :listing="$listing" :level="3" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section id="how-it-works" class="mx-auto w-full max-w-3xl space-y-6 px-5 py-14" data-picture="continuing" aria-labelledby="how-title">
                <div class="space-y-1" data-reveal>
                    <flux:heading size="xl" level="2" id="how-title">{{ __('How RentDirect FUTA works') }}</flux:heading>
                    <flux:text>{{ __('Four steps from an empty room to an agreed deal, with no caretaker in the middle.') }}</flux:text>
                </div>

                <ol class="grid gap-4 sm:grid-cols-2">
                    @foreach ([
                        ['home', __('Landlord lists'), __('A verified landlord uploads the property with real photos, price and details.')],
                        ['magnifying-glass', __('Student searches'), __('Students browse verified listings by price, location and type.')],
                        ['chat-bubble-left-right', __('Direct messaging'), __('The student contacts the landlord directly inside the app.')],
                        ['document-check', __('Fair deal closed'), __('Both sides see the same written terms, and the deal counts only when the other person accepts.')],
                    ] as [$icon, $step, $explanation])
                        <li data-reveal>
                            <flux:card class="h-full space-y-3">
                                <flux:icon :name="$icon" class="text-accent-content" />
                                <flux:heading size="lg" level="3">{{ $loop->iteration }}. {{ $step }}</flux:heading>
                                <flux:text>{{ $explanation }}</flux:text>
                            </flux:card>
                        </li>
                    @endforeach
                </ol>

                <dl class="grid gap-6 pt-4 sm:grid-cols-2">
                    @foreach ([
                        [__('Landlord verification'), __('NIN, property documents and ownership proof are checked before listing.')],
                        [__('Student ID verification'), __('FUTA matric number and student ID are sent at signup and checked before messaging.')],
                        [__('In-app messaging'), __('A private chat between one student and the landlord.')],
                        [__('Ratings and reviews'), __('Students rate landlords after an agreed deal.')],
                        [__('Map-based search'), __('See homes near FUTA and filter by distance and area.')],
                        [__('Vacancy alerts'), __('Hear about it as soon as a matching room is listed.')],
                    ] as [$feature, $explanation])
                        <div class="space-y-1" data-reveal>
                            <dt><flux:heading>{{ $feature }}</flux:heading></dt>
                            <dd><flux:text>{{ $explanation }}</flux:text></dd>
                        </div>
                    @endforeach
                </dl>
            </section>

            <section id="trust" class="mx-auto w-full max-w-3xl px-5 py-14" data-picture="library" aria-labelledby="trust-title">
                <div class="grid items-start gap-8 bg-accent p-6 text-accent-foreground sm:grid-cols-[2fr_3fr] sm:p-8">
                    <div class="space-y-2" data-reveal>
                        <p class="stat-number">95%</p>
                        <p>{{ __('of surveyed students preferred a direct landlord-to-student platform.') }}</p>
                    </div>
                    <div class="space-y-3" data-reveal>
                        <flux:heading size="xl" level="2" id="trust-title" class="!text-accent-foreground">{{ __('Trust starts here') }}</flux:heading>
                        <p>{{ __('Landlord identity and property documents are reviewed before a home can be listed. Students sign up with their FUTA matric number and student ID.') }}</p>
                        <p class="text-sm">{{ __('Based on the 150-student survey described in the CVE 507 Group 1 presentation.') }}</p>
                    </div>
                </div>
            </section>

            <section class="mx-auto w-full max-w-3xl px-5 py-14" data-picture="futa-campus" aria-labelledby="owner-title">
                <div class="space-y-4 bg-zinc-100 p-6 sm:p-8" data-reveal>
                    <flux:heading size="xl" level="2" id="owner-title">{{ __('Own a student rental?') }}</flux:heading>
                    <flux:text class="max-w-md">{{ __('RentDirect is designed to help FUTA students and local landlords connect without hidden middleman fees.') }}</flux:text>
                    <flux:button variant="primary" icon:trailing="arrow-right" :href="route('register', ['role' => 'landlord'])">{{ __('Create a landlord account') }}</flux:button>
                </div>
            </section>

            <footer class="mx-auto w-full max-w-3xl space-y-4 px-5 py-10">
                <a class="brand" href="{{ route('home') }}">rent<span>direct</span></a>
                <flux:text>{{ __('Student housing, direct. Built for the FUTA community in Akure.') }}</flux:text>
                <details class="text-sm">
                    <summary class="w-fit cursor-pointer text-accent-content">{{ __('Photo credits') }}</summary>
                    <ul class="mt-3 list-disc space-y-2 ps-5 text-zinc-600 [&_a]:underline [&_a]:underline-offset-3">
                        <li><a href="https://commons.wikimedia.org/wiki/File:Federal_University_of_Technology,_Akure,_Ondo_State_2.jpg">“Federal University of Technology, Akure, Ondo State 2”</a> by Favouridowu, <a href="https://creativecommons.org/licenses/by-sa/4.0">CC BY-SA 4.0</a>, via Wikimedia Commons.</li>
                        <li><a href="https://commons.wikimedia.org/wiki/File:Federal_University_of_Technology,_Akure,_Ondo_State_5.jpg">“Federal University of Technology, Akure, Ondo State 5”</a> by Favouridowu, <a href="https://creativecommons.org/licenses/by-sa/4.0">CC BY-SA 4.0</a>, via Wikimedia Commons.</li>
                        <li><a href="https://commons.wikimedia.org/wiki/File:Centre_for_Continuing_Education,_Federal_University_of_Technology,_Akure,_Ondo_State..jpg">“Centre for Continuing Education, Federal University of Technology, Akure, Ondo State”</a> by Favouridowu, <a href="https://creativecommons.org/licenses/by-sa/4.0">CC BY-SA 4.0</a>, via Wikimedia Commons.</li>
                        <li><a href="https://commons.wikimedia.org/wiki/File:Albert_Ilemobade_Library,_Federal_University_of_Technology,_Akure,_Ondo_State_2.jpg">“Albert Ilemobade Library, Federal University of Technology, Akure, Ondo State 2”</a> by Favouridowu, <a href="https://creativecommons.org/licenses/by-sa/4.0">CC BY-SA 4.0</a>, via Wikimedia Commons.</li>
                    </ul>
                </details>
                <flux:text size="sm">{{ __('Campus photos show FUTA in Akure, not rental properties. Listing distances are straight-line estimates from campus.') }}</flux:text>
            </footer>
        </div>

        <figure class="photo-rail" aria-label="Photographs of the FUTA campus in Akure">
            <img class="photo-base" src="{{ asset('images/federal-university-of-technology-akure-ondo-state.jpg') }}" alt="" width="1920" height="1436" fetchpriority="high" aria-hidden="true">
            <div class="photo-stage" data-reveal>
                <img class="photo-scene is-active" src="{{ asset('images/federal-university-of-technology-akure-ondo-state.jpg') }}" alt="The FUTA monument at the Federal University of Technology Akure" width="1920" height="1436" data-scene-image="futa-sign">
                <img class="photo-scene"src="{{ asset('images/federal-university-of-technology-akure-ondo-state-2.jpg') }}" alt="A sign for the Federal University of Technology Akure beside the campus road" width="1920" height="1436" loading="lazy" data-scene-image="futa-campus" aria-hidden="true">
                <img class="photo-scene" src="{{ asset('images/centre-for-continuing-education-federal-university-of.jpg') }}" alt="Centre for Continuing Education building at FUTA" width="1920" height="1436" loading="lazy" data-scene-image="continuing" aria-hidden="true">
                <img class="photo-scene" src="{{ asset('images/albert-ilemobade-library-federal-university-of-technology.jpg') }}" alt="Albert Ilemobade Library building at FUTA" width="1920" height="1436" loading="lazy" data-scene-image="library" aria-hidden="true">
                <figcaption class="photo-caption">
                    <div>
                        <p class="photo-title" data-photo-caption>FUTA campus, Akure</p>
                        <p class="photo-description">A place to call home, close to campus.</p>
                    </div>
                    <span>Photos of campus · not listings</span>
                </figcaption>
            </div>
        </figure>
    </div>
</x-layouts::public>
