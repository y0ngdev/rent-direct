<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Find student housing around FUTA and connect directly with landlords. Clear rents, verified details, no caretaker middlemen.">
        <title>RentDirect FUTA — Student housing, direct</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:wght@400;600&family=Young+Serif&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="rentdirect">
        <div class="site-layout">
            <main class="content-column">
                <header class="site-nav">
                    <a class="brand" href="{{ route('home') }}" aria-label="RentDirect FUTA home">rent<span>direct</span></a>
                    <nav class="main-nav" aria-label="Main navigation">
                        <a href="#homes">Find a home</a>
                        <a href="#how-it-works">How it works</a>
                        <a href="#trust">Trust</a>
                    </nav>
                    <div class="nav-actions">
                        @if (Route::has('login'))
                            <a class="login-link" href="{{ route('login') }}">Log in</a>
                        @endif
                        @if (Route::has('register'))
                            <a class="nav-cta" href="{{ route('register') }}">Sign up</a>
                        @endif
                    </div>
                </header>

                <section class="hero-section" aria-labelledby="hero-title">
                    <div class="hero-copy" data-reveal>
                        <h1 id="hero-title">Find a home.<br>Deal direct.</h1>
                        <p>RentDirect connects FUTA students with landlords around Akure — with clear rent and no caretaker middlemen.</p>
                    </div>

                    <form id="listing-search" class="search-form" data-listing-search>
                        <label>
                            <span>Area</span>
                            <select name="area">
                                <option value="">All areas</option>
                                <option value="north-gate">North gate</option>
                                <option value="south-gate">South gate</option>
                                <option value="road-block">Road block</option>
                                <option value="ilesha-road">Ilesha Road axis</option>
                            </select>
                        </label>
                        <label>
                            <span>Home type</span>
                            <select name="type">
                                <option value="">Any type</option>
                                <option value="self-con">Self-con</option>
                                <option value="shared-room">Shared room</option>
                                <option value="one-bedroom">1-bedroom flat</option>
                            </select>
                        </label>
                        <label class="budget-field">
                            <span>Max rent per year</span>
                            <input name="budget" type="number" min="0" inputmode="numeric" placeholder="e.g. 120000" aria-label="Maximum yearly rent in naira">
                        </label>
                        <button class="search-button" type="submit">Search homes <span aria-hidden="true">→</span></button>
                    </form>

                    <a class="browse-link" href="#homes">Browse example homes <span aria-hidden="true">↓</span></a>
                </section>

                <section id="homes" class="homes-section content-section" data-picture="futa-sign" aria-labelledby="homes-title">
                    <div class="section-heading">
                        <h2 id="homes-title" data-reveal>Homes near FUTA</h2>
                        <p data-reveal>Compare the details first. Reach out to the owner directly when a place feels right.</p>
                    </div>

                    <div class="results-heading">
                        <p id="listing-count" aria-live="polite">3 example listings</p>
                        <button class="clear-search" type="reset" form="listing-search">Show all homes</button>
                    </div>

                    <div class="listing-list" aria-live="polite">
                        <article class="listing-row" data-listing data-area="south-gate" data-type="self-con" data-price="85000" data-reveal>
                            <div>
                                <p class="listing-name">Modern self-con room</p>
                                <p class="listing-location">Stateline Junction, South gate</p>
                                <p class="listing-note">Example listing · Details to be confirmed</p>
                            </div>
                            <p class="listing-price"><strong>₦85,000</strong><span>per year</span></p>
                        </article>
                        <article class="listing-row" data-listing data-area="road-block" data-type="one-bedroom" data-price="230000" data-reveal>
                            <div>
                                <p class="listing-name">1-bedroom flat</p>
                                <p class="listing-location">Road block</p>
                                <p class="listing-note">Example listing · Details to be confirmed</p>
                            </div>
                            <p class="listing-price"><strong>₦230,000</strong><span>per year</span></p>
                        </article>
                        <article class="listing-row" data-listing data-area="north-gate" data-type="shared-room" data-price="45000" data-reveal>
                            <div>
                                <p class="listing-name">Shared room · 2 persons</p>
                                <p class="listing-location">North gate</p>
                                <p class="listing-note">Example listing · Details to be confirmed</p>
                            </div>
                            <p class="listing-price"><strong>₦45,000</strong><span>per year</span></p>
                        </article>
                    </div>
                    <p class="empty-results" hidden>No example homes match those filters. Try another area, type or budget.</p>
                    <p class="demo-notice" data-reveal>These sample homes come from the presentation mockup. Live availability, photos and landlord details must be added before launch.</p>
                </section>

                <section id="how-it-works" class="how-section content-section" data-picture="continuing" aria-labelledby="how-title">
                    <div class="section-heading">
                        <h2 id="how-title" data-reveal>A simpler way to rent</h2>
                        <p data-reveal>One place to find a room, understand the cost and speak to the person responsible for it.</p>
                    </div>
                    <ol class="process-list">
                        <li>
                            <h3 data-reveal>Choose your area</h3>
                            <p data-reveal>Search around North gate, South gate, Road block and the Ilesha Road axis.</p>
                        </li>
                        <li>
                            <h3 data-reveal>Compare the full rent</h3>
                            <p data-reveal>See the yearly price and property details together, before arranging a visit.</p>
                        </li>
                        <li>
                            <h3 data-reveal>Talk to the landlord</h3>
                            <p data-reveal>Contact the owner directly, ask questions and agree on next steps without a caretaker in the middle.</p>
                        </li>
                    </ol>
                </section>

                <section id="trust" class="trust-section content-section" data-picture="library" aria-labelledby="trust-title">
                    <div class="trust-stat">
                        <p class="stat-number" data-reveal>95%</p>
                        <p data-reveal>of surveyed students preferred a direct landlord-to-student platform.</p>
                    </div>
                    <div class="trust-copy">
                        <h2 id="trust-title" data-reveal>Trust starts here</h2>
                        <p data-reveal>The proposed platform verifies landlord identity and property documents before a verification badge is shown. Students would also sign up with a FUTA ID.</p>
                        <p class="source-note" data-reveal>Based on the 150-student survey described in the CVE 507 Group 1 presentation.</p>
                    </div>
                </section>

                <section class="owner-section content-section" data-picture="futa-campus" aria-labelledby="owner-title">
                    <div class="owner-copy">
                        <h2 id="owner-title" data-reveal>Own a student rental?</h2>
                        <p data-reveal>RentDirect is designed to help FUTA students and local landlords connect without hidden middleman fees.</p>
                        @if (Route::has('register'))
                            <a class="owner-cta" data-reveal href="{{ route('register') }}">Create an account <span aria-hidden="true">→</span></a>
                        @endif
                    </div>
                </section>

                <footer class="site-footer">
                    <a class="brand footer-brand" href="{{ route('home') }}">rent<span>direct</span></a>
                    <p>Student housing, direct. Built for the FUTA community in Akure.</p>
                    <details class="photo-credits">
                        <summary>Photo credits</summary>
                        <ul>
                            <li><a href="https://commons.wikimedia.org/wiki/File:Federal_University_of_Technology,_Akure,_Ondo_State_2.jpg">“Federal University of Technology, Akure, Ondo State 2”</a> by Favouridowu, <a href="https://creativecommons.org/licenses/by-sa/4.0">CC BY-SA 4.0</a>, via Wikimedia Commons.</li>
                            <li><a href="https://commons.wikimedia.org/wiki/File:Federal_University_of_Technology,_Akure,_Ondo_State_5.jpg">“Federal University of Technology, Akure, Ondo State 5”</a> by Favouridowu, <a href="https://creativecommons.org/licenses/by-sa/4.0">CC BY-SA 4.0</a>, via Wikimedia Commons.</li>
                            <li><a href="https://commons.wikimedia.org/wiki/File:Centre_for_Continuing_Education,_Federal_University_of_Technology,_Akure,_Ondo_State..jpg">“Centre for Continuing Education, Federal University of Technology, Akure, Ondo State”</a> by Favouridowu, <a href="https://creativecommons.org/licenses/by-sa/4.0">CC BY-SA 4.0</a>, via Wikimedia Commons.</li>
                            <li><a href="https://commons.wikimedia.org/wiki/File:Albert_Ilemobade_Library,_Federal_University_of_Technology,_Akure,_Ondo_State_2.jpg">“Albert Ilemobade Library, Federal University of Technology, Akure, Ondo State 2”</a> by Favouridowu, <a href="https://creativecommons.org/licenses/by-sa/4.0">CC BY-SA 4.0</a>, via Wikimedia Commons.</li>
                        </ul>
                    </details>
                    <p class="footer-note">Campus photos show FUTA in Akure, not rental properties. Example listings are not live vacancies.</p>
                </footer>
            </main>

            <figure class="photo-rail" aria-label="Photographs of the FUTA campus in Akure">
                <img class="photo-base" src="{{ asset('images/federal-university-of-technology-akure-ondo-state.jpg') }}" alt="" width="1920" height="1436" fetchpriority="high" aria-hidden="true">
                <div class="photo-stage" data-reveal>
                    <img class="photo-scene" src="{{ asset('images/federal-university-of-technology-akure-ondo-state-2.jpg') }}" alt="A sign for the Federal University of Technology Akure beside the campus road" width="1920" height="1436" loading="lazy" data-scene-image="futa-campus" aria-hidden="true">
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
    </body>
</html>
