<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') | Portofolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500&family=Montserrat:ital,wght@1,800;1,900&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-linear-to-br from-deep to-abyss font-body text-paper">
<div class="sea" aria-hidden="true">
  @for ($i = 0; $i < 14; $i++)
    @php $size = rand(6, 28); @endphp
    <span class="bubble"
          style="left: {{ rand(2, 98) }}%; width: {{ $size }}px; height: {{ $size }}px; animation-duration: {{ rand(9, 20) }}s; animation-delay: -{{ rand(0, 20) }}s;"></span>
  @endfor
</div>
<div class="depth" aria-hidden="true">
  <div class="beam"></div>

  <svg class="stairs" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMax slice">
    <defs>
      <linearGradient id="stair-fade" gradientUnits="userSpaceOnUse" x1="0" y1="900" x2="0" y2="0">
        <stop offset="0" stop-color="#8aeaff" stop-opacity="0.24"/>
        <stop offset="1" stop-color="#8aeaff" stop-opacity="0"/>
      </linearGradient>
    </defs>
    <g fill="url(#stair-fade)">
      @for ($i = 0; $i < 14; $i++)
        @php $w = 1000 - $i * 55; @endphp
        <rect x="{{ 800 - $w / 2 }}" y="{{ 860 - $i * 38 }}" width="{{ $w }}" height="28"/>
      @endfor
      <rect x="110"  y="0" width="80" height="900"/>
      <rect x="260"  y="0" width="50" height="900"/>
      <rect x="1290" y="0" width="50" height="900"/>
      <rect x="1410" y="0" width="80" height="900"/>
    </g>
  </svg>

  <div class="ring"></div>
</div>

<div class="spot" aria-hidden="true"></div>
<div class="vignette" aria-hidden="true"></div>
<div class="hud" aria-hidden="true"></div>
<div class="grain" aria-hidden="true"></div>
<div id="wipe" aria-hidden="true"></div>
<div id="app">
  @yield('content')
</div>
</body>
</html>