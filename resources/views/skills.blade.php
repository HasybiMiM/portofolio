@extends('layouts.app')

@section('title', 'Skills')

@section('content')
@php
  // ===== Edit data di sini (level 1-5) =====
  $ranks = [1 => 'Pemula', 2 => 'Dasar', 3 => 'Menengah', 4 => 'Mahir', 5 => 'Ahli'];

  $groups = [
    'Bahasa' => [
      'C++'        => 3,
      'Python'     => 1,
      'JavaScript' => 2,
    ],
    'Framework & Data' => [
      'Flutter'      => 2,
      'Laravel'      => 2,
      'Tailwind CSS' => 2,
      'Supabase'     => 2,
    ],
    'Tools' => [
      'Git & GitHub' => 3,
      'Web Scraping' => 2,
      'ChatGPT'      => 2,
    ],
  ];

  $learning = ['Laravel', 'Flutter'];

  // ----- Data radar: 6 skill teratas -----
  $flat = [];
  foreach ($groups as $items) {
    foreach ($items as $skillName => $skillLevel) {
      $flat[$skillName] = $skillLevel;
    }
  }
  arsort($flat);
  $top    = array_slice($flat, 0, 6, true);
  $names  = array_keys($top);
  $levels = array_values($top);
  $count  = count($top);
  $cx = 150; $cy = 150; $R = 105;

  $pt   = fn ($i, $r) => [
    round($cx + $r * cos(deg2rad(-90 + $i * 360 / $count)), 1),
    round($cy + $r * sin(deg2rad(-90 + $i * 360 / $count)), 1),
  ];
  $ring = fn ($r) => collect(range(0, $count - 1))->map(fn ($i) => implode(',', $pt($i, $r)))->implode(' ');
  $data = collect($levels)->map(fn ($l, $i) => implode(',', $pt($i, $R * $l / 5)))->implode(' ');
@endphp

<x-screen title="Skills" sub="Kemampuan" no="03">
  <div class="grid items-start gap-12 lg:grid-cols-[minmax(18rem,26rem)_1fr]">

    {{-- Radar --}}
    <div>
      <h2 class="label">Skill teratas</h2>
      <svg class="radar" viewBox="-50 -5 400 310" role="img" aria-label="Grafik radar skill teratas">
        @for ($lv = 1; $lv <= 5; $lv++)
          <polygon class="radar-ring" points="{{ $ring($R * $lv / 5) }}"/>
        @endfor

        @for ($i = 0; $i < $count; $i++)
          @php [$x, $y] = $pt($i, $R); @endphp
          <line class="radar-axis" x1="{{ $cx }}" y1="{{ $cy }}" x2="{{ $x }}" y2="{{ $y }}"/>
        @endfor

        <g class="radar-grow">
          <polygon class="radar-data" points="{{ $data }}"/>
          @foreach ($levels as $i => $l)
            @php [$x, $y] = $pt($i, $R * $l / 5); @endphp
            <circle class="radar-dot" cx="{{ $x }}" cy="{{ $y }}" r="3.5"/>
          @endforeach
        </g>

        @foreach ($names as $i => $label)
          @php
            [$x, $y] = $pt($i, $R + 16);
            $anchor = $x < $cx - 5 ? 'end' : ($x > $cx + 5 ? 'start' : 'middle');
          @endphp
          <text class="radar-label" x="{{ $x }}" y="{{ $y + 4 }}" text-anchor="{{ $anchor }}">{{ strtoupper($label) }}</text>
        @endforeach
      </svg>
    </div>

    {{-- Daftar --}}
    <div class="flex flex-col gap-8">
      @foreach ($groups as $group => $skills)
        <section>
          <h2 class="label">{{ $group }}</h2>
          @foreach ($skills as $skill => $level)
            <div class="skill-row" title="{{ $ranks[$level] }}">
              <span class="nm">{{ $skill }}</span>
              <div class="flex gap-1.5" role="img" aria-label="{{ $skill }}: level {{ $level }} dari 5">
                @for ($i = 1; $i <= 5; $i++)
                  <span class="pip {{ $i <= $level ? 'on' : '' }}" style="--i: {{ $i }}"></span>
                @endfor
              </div>
              <span class="lv"><small>LV</small>{{ $level }}</span>
            </div>
          @endforeach
        </section>
      @endforeach

      <section>
        <h2 class="label">Sedang dipelajari</h2>
        <ul class="flex flex-wrap gap-2">
          @foreach ($learning as $item)
            <li class="chip">{{ $item }}</li>
          @endforeach
        </ul>
      </section>
    </div>

  </div>
</x-screen>
@endsection