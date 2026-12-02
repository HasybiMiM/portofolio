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
<div id="wipe" aria-hidden="true"></div>
<div id="app">
  @yield('content')
</div>
</body>
</html>