<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>{{ filled($title ?? null) ? $title.' - RentDirect FUTA' : 'RentDirect FUTA' }}</title>
@if (filled($description ?? null))
    <meta name="description" content="{{ $description }}">
@endif

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400..700&display=swap" rel="stylesheet">

@fonts

{{-- Public and sign-in pages are always light, so @fluxAppearance is left out. --}}
@vite(['resources/css/app.css', 'resources/js/app.js'])
