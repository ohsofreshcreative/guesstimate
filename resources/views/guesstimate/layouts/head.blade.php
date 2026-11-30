<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>@hasSection('title')@yield('title') – @endif Guesstimate</title>
{{-- Ikona witryny z ustawień WordPressa (Wygląd → Dostosuj → Tożsamość witryny); bez ikony nic się nie wypisuje. --}}
@php(wp_site_icon())

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">

@vite(['resources/css/guesstimate.css', 'resources/js/guesstimate.js'])
