<!doctype html>
<html lang="en" data-type="service" data-radius="soft" data-buttons="solid" data-motion>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>RentDirect: student housing near FUTA in Akure</title>
<meta name="description" content="Vacant student rooms around FUTA from landlords whose documents are checked, agreed directly between student and landlord.">
<meta property="og:type" content="website">
<meta property="og:title" content="RentDirect: student housing near FUTA in Akure">
<meta property="og:description" content="Search vacant student rooms and deal with the landlord directly.">
<meta property="og:image" content="{{ asset('images/apartment-block-accra.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<meta name="theme-color" content="#f7f9fa">
<meta name="site-kind" content="other">
<meta name="page-type" content="service">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400..700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/system.css') }}">
<link rel="stylesheet" href="{{ asset('assets/ui/cards.css') }}">
<link rel="stylesheet" href="{{ asset('assets/motion/motion.css') }}">
<link rel="stylesheet" href="{{ asset('assets/backgrounds/backgrounds.css') }}">
<link rel="stylesheet" href="{{ asset('assets/layout/layout.css') }}">
<link rel="stylesheet" href="{{ asset('assets/icons/icon.css') }}">
<style>
:root {
  --p-bg: #f7f9fa; --p-surface: #ecf0f2; --p-ink: #1f3038; --p-muted: #5d6b72;
  --p-accent: #0d7480; --p-accent-ink: #f7f9fa; --p-action: #0d7480; --p-action-ink: #f7f9fa;
  --p-inv-bg: #1f3038; --p-inv-surface: #2c3c44; --p-inv-ink: #f7f9fa; --p-inv-muted: #9ea7ab;
  --p-inv-accent: #f7f9fa; --p-inv-accent-ink: #1f3038; --p-inv-action: #f7f9fa; --p-inv-action-ink: #1f3038;
  --font-display: "Hanken Grotesk", system-ui, sans-serif;
  --font-text: "Hanken Grotesk", system-ui, sans-serif;
  --display-weight: 400;
  --display-tracking: -0.03em;
  --display-tracking-xl: -0.038em;
}
</style>
<script>document.documentElement.classList.add('m-enter');setTimeout(()=>document.documentElement.classList.add('m-enter-done'),700)</script>
<script>document.documentElement.classList.add('mo-js');setTimeout(()=>document.documentElement.classList.add('mo-safe'),2500)</script>
<link rel="modulepreload" href="{{ asset('assets/moments/moments.js') }}">
<link rel="modulepreload" href="{{ asset('assets/moments/lib.js') }}">
<link rel="modulepreload" href="{{ asset('assets/moments/photo-chapters/moment.js') }}">
<link rel="modulepreload" href="{{ asset('assets/moments/word-highlight/moment.js') }}">
<style>
  /* a listing photograph keeps one shape in its card; on a phone the full-width one is wider */
  #homes .tile img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: var(--r-lg); }
  #homes .tile a { display: grid; gap: var(--s-2); }
  @media (max-width: 639px) { #homes .tile:last-child:nth-child(odd) img { aspect-ratio: 16 / 9; } }
  /* the checks list beside its photograph */
  #checks .rows__name small { display: block; font-weight: 400; color: var(--muted); font-size: var(--t-body); }
  .side-photo { position: relative; overflow: hidden; border-radius: var(--r-lg); min-height: 280px; }
  .side-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
  /* each photograph beside text runs to the foot of its screen */
  @media (min-width: 1024px) { #checks .grid, #landlords .grid { grid-template-rows: minmax(0, 1fr); } .side-photo { align-self: stretch; } }
  /* stacked: the photograph keeps its own shape across the column */
  @media (max-width: 1023px) { .side-photo { align-self: start; width: 100%; aspect-ratio: 4 / 3; min-height: 0; margin-top: var(--s-5); } }
</style>
</head>
<body>
<!-- type: service
     deal: hero split, nav nav-centre, close close-photo, footer footer-dark, rhythm dark-band, buttons solid, mark: the client's wordmark
     moments: photo-chapters (#renting), word-highlight (#why) -->
<header class="nav nav--centre">
  <div class="wrap nav__bar">
    <a class="skip-link" href="#top">Skip to content</a>
    <a class="nav__logo" href="#top">rentdirect</a>
    <nav class="nav__links" aria-label="Main">
      <div class="nav__item">
        <a class="nav__link" href="#homes">Homes <svg class="chev" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5l3 3 3-3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <div class="nav__menu">
          <div class="wrap grid">
            <div class="menu-col span-3">
              <p class="t-label">Areas</p>
              @foreach ($areas as $area)
                <a href="{{ route('listings.index', ['area' => $area->value]) }}">{{ $area->label() }}</a>
              @endforeach
            </div>
            <div class="menu-col span-3">
              <p class="t-label">Sort</p>
              <a href="{{ route('listings.index', ['sort' => 'cheapest']) }}">Lowest rent</a>
              <a href="{{ route('listings.index', ['sort' => 'closest']) }}">Closest to campus</a>
            </div>
          </div>
        </div>
      </div>
      <div class="nav__item"><a class="nav__link" href="#renting">Renting</a></div>
      <div class="nav__item"><a class="nav__link" href="#checks">Checks</a></div>
      <div class="nav__item"><a class="nav__link" href="#landlords">Landlords</a></div>
    </nav>
    <div class="nav__actions">
      @auth
        <a class="nav__link" href="{{ route('dashboard') }}">Dashboard</a>
      @else
        <a class="nav__link" href="{{ route('login') }}">Log in</a>
      @endauth
      <a class="btn btn--primary" href="{{ route('listings.index') }}">Search homes</a>
    </div>
    <button class="nav__toggle" type="button" aria-expanded="false" aria-label="Menu">
      <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M2 5h14M2 13h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
    </button>
  </div>
</header>

<main id="top">
  <section class="hero hero--split" data-enter aria-labelledby="hero-h">
    <div class="wrap"><div class="hero-text grid hero__grid">
      <div class="hero__text span-5">
        <h1 id="hero-h">Student housing near FUTA in Akure</h1>
        <p class="hero__lead">Find vacant rooms by rent, area and distance, message the landlord in the app and agree the terms in writing, with no caretaker.</p>
        <div class="btn-row">
          <a class="btn btn--primary" href="{{ route('listings.index') }}">Search homes</a>
          <a class="btn btn--secondary" href="{{ route('register', ['role' => 'landlord']) }}">Add your rental</a>
        </div>
      </div>
      <div class="hero__media span-6 start-7">
        <img src="{{ asset('images/apartment-block-accra.jpg') }}" alt="A four-storey apartment block with balconies under a tiled roof" width="1920" height="1724" fetchpriority="high" data-source="library" data-subject="apartment block">
        @if ($lowestRent)
          <div class="ly-float">
            <div class="ly-float__row"><span class="ly-live">Vacant now</span><span>per year</span></div>
            <div class="ly-float__title">Rooms from {{ $lowestRent }}</div>
          </div>
        @endif
      </div>
    </div></div>
  </section>

  <section class="section" id="homes" aria-labelledby="homes-h">
    <div class="wrap">
      <div class="section-head section-head--split">
        <div><h2 id="homes-h">Vacant homes near FUTA</h2></div>
        <a class="link" href="{{ route('listings.index') }}">See every home on the map</a>
      </div>
      @if ($listings->isEmpty())
        <p class="t-lead measure">No homes are listed yet. Create a student account and save an alert to hear about the first one.</p>
        <p><a class="link" href="{{ route('register') }}">Create a student account</a></p>
      @else
        <ul class="grid">
          @foreach ($listings as $listing)
            <li class="tile span-4">
              <a href="{{ route('listings.show', $listing) }}">
                @if ($listing->photos->isNotEmpty())
                  <img src="{{ $listing->photos->first()->url() }}" alt="Photograph for {{ $listing->title }}" width="1280" height="960" loading="lazy" data-source="client" data-subject="listing">
                @endif
                <h3 class="t-card">{{ $listing->title }}</h3>
                <p class="muted">{{ $listing->area->label() }}, {{ $listing->distance_km }} km from campus</p>
                <p>{{ $listing->formattedRent() }} a year</p>
              </a>
            </li>
          @endforeach
        </ul>
      @endif
    </div>
  </section>

  <section class="section" id="renting" data-moment="photo-chapters" aria-labelledby="renting-h">
    <div class="wrap mo-ph">
      <div class="mo-ph__head"><h2 id="renting-h">How renting works</h2><p>Four steps take a vacant room to an agreed deal.</p></div>
      <ol class="mo-ph__list">
        <li class="mo-ph__ch">
          <figure class="mo-ph__pic"><img src="{{ asset('images/two-storey-house-accra.jpg') }}" alt="A two-storey house with a balcony behind a red wall" width="1920" height="1440" loading="lazy" data-source="library" data-subject="house"></figure>
          <h3>The landlord lists the home</h3>
          <p>A checked landlord adds photos, the yearly rent and the details, then pins the home on the map.</p>
        </li>
        <li class="mo-ph__ch">
          <figure class="mo-ph__pic"><img src="{{ asset('images/houses-katampe-hill-abuja.jpg') }}" alt="Houses behind perimeter walls seen from a hill" width="1920" height="1440" loading="lazy" data-source="library" data-subject="houses"></figure>
          <h3>The student searches</h3>
          <p>Filter vacant rooms by rent, area, home type and distance from campus, as a list or on the map.</p>
        </li>
        <li class="mo-ph__ch">
          <figure class="mo-ph__pic"><img src="{{ asset('images/single-upper-room.jpg') }}" alt="A pink house with an outside staircase to the upper room" width="1920" height="1279" loading="lazy" data-source="library" data-subject="upstairs room"></figure>
          <h3>They message each other</h3>
          <p>A verified student writes to the landlord in the app, and the chat stays private to both.</p>
        </li>
        <li class="mo-ph__ch">
          <figure class="mo-ph__pic"><img src="{{ asset('images/apartment-living-room.jpg') }}" alt="A furnished living room with a blue wall and an orange armchair" width="1920" height="1440" loading="lazy" data-source="library" data-subject="living room"></figure>
          <h3>Both agree the deal</h3>
          <p>One side writes the terms. When the other accepts, the deal is recorded and the home shows as rented.</p>
        </li>
      </ol>
    </div>
  </section>

  <section class="section statement" id="why" data-moment="word-highlight" aria-label="Why students deal direct">
    <div class="wrap">
      <p class="mo-wh__text">In a survey of 150 students, 95% preferred to deal with the landlord <strong>directly</strong>, and see the rent before arranging any visit.</p>
      <p class="t-small muted">Student survey reported in the CVE 507 Group 1 presentation.</p>
    </div>
  </section>

  <section class="section ground-inverse" id="checks" aria-labelledby="checks-h" style="--hm: 2">
    <div class="wrap">
      <div class="section-head"><h2 id="checks-h">Documents checked before contact</h2></div>
      <div class="grid fill">
        <ul class="rows span-6">
          <li><span class="rows__name">Landlords<small>NIN, property document and proof of ownership</small></span><span class="rows__value">Before listing</span></li>
          <li><span class="rows__name">Students<small>FUTA matric number and student ID card</small></span><span class="rows__value">Before messaging</span></li>
          <li><span class="rows__name">Reviews<small>Written by the student on an agreed deal</small></span><span class="rows__value">After a deal</span></li>
          <li><span class="rows__name">Alerts<small>In the app and by email for saved searches</small></span><span class="rows__value">On new rooms</span></li>
        </ul>
        <div class="side-photo span-6 start-7">
          <img src="{{ asset('images/apartment-bedroom.jpg') }}" alt="A made bed with a bench and a writing table in a bright room" width="1280" height="960" loading="lazy" data-source="library" data-subject="bedroom">
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="landlords" aria-labelledby="landlords-h" style="--hm: 2">
    <div class="wrap">
      <div class="grid fill">
        <div class="span-5">
          <div class="section-head">
            <h2 id="landlords-h">For landlords with student rooms</h2>
            <p>Send your documents once. After approval you add photos, set the yearly rent and answer students yourself.</p>
          </div>
          <a class="btn btn--secondary" href="{{ route('register', ['role' => 'landlord']) }}">Add your rental</a>
        </div>
        <div class="side-photo span-6 start-7">
          <img src="{{ asset('images/storey-building-ghana.jpg') }}" alt="A two-storey building with an upstairs veranda and shops below" width="1280" height="852" loading="lazy" data-source="library" data-subject="storey building">
        </div>
      </div>
    </div>
  </section>
</main>

<footer class="footer closing footer--dark ground-inverse" id="contact" aria-labelledby="close-h">
  <div class="wrap">
    <div class="closing__cta close--photo">
      <div class="section-head--split">
        <div><h2 id="close-h">Find your next room</h2><p class="t-lead">Browsing is open to everyone.</p></div>
        <a class="btn btn--primary" href="{{ route('listings.index') }}">Search homes</a>
      </div>
      <div class="close__media"><img src="{{ asset('images/rooftop-terrace-accra.jpg') }}" alt="A white apartment building with a roof terrace and balconies" width="1920" height="1440" loading="lazy" data-source="library" data-subject="apartment terrace"></div>
    </div>
    <div class="closing__links">
      <div class="grid">
        <div class="span-6 stack-4">
          <a class="nav__logo" href="#top">rentdirect</a>
          <p class="footer__lede">Student housing near FUTA, agreed between student and landlord.</p>
        </div>
        <div class="span-3 start-7 footer__col">
          <h3>Areas</h3>
          <ul>
            @foreach ($areas as $area)
              <li><a href="{{ route('listings.index', ['area' => $area->value]) }}">{{ $area->label() }}</a></li>
            @endforeach
          </ul>
        </div>
        <div class="span-3 footer__col">
          <h3>Account</h3>
          <ul>
            @auth
              <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
            @else
              <li><a href="{{ route('login') }}">Log in</a></li>
              <li><a href="{{ route('register') }}">Create a student account</a></li>
            @endauth
          </ul>
        </div>
      </div>
      <div class="footer__legal">
        <span>&copy; {{ now()->year }} RentDirect</span>
        <a class="credits" href="{{ route('credits') }}">Photographs via Wikimedia Commons</a>
      </div>
    </div>
  </div>
</footer>

<script type="module" src="{{ asset('assets/system.js') }}"></script>
<script type="module" src="{{ asset('assets/motion/motion.js') }}"></script>
<script type="module" src="{{ asset('assets/layout/layout.js') }}"></script>
</body>
</html>
