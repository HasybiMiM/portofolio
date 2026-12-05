@extends('layouts.app')

@section('title', 'Home')

@section('content')
<main class="relative min-h-screen overflow-hidden">

  {{-- Latar tambahan --}}
  <div class="surface" aria-hidden="true"></div>

  <div class="shards" aria-hidden="true">
    <span style="--x:42%; --y:10%; --s:80px;  --r:-18deg; --d:9s"></span>
    <span style="--x:58%; --y:66%; --s:110px; --r:14deg;  --d:11s"></span>
    <span style="--x:80%; --y:30%; --s:60px;  --r:30deg;  --d:8s"></span>
    <span style="--x:90%; --y:72%; --s:90px;  --r:-10deg; --d:12s"></span>
    <span style="--x:34%; --y:48%; --s:50px;  --r:22deg;  --d:10s"></span>
    <span style="--x:70%; --y:8%;  --s:70px;  --r:-32deg; --d:13s"></span>
  </div>

  <span class="pointer-events-none absolute right-[-2vw] top-[16vh] hidden -rotate-6 select-none font-display font-black uppercase italic leading-none tracking-tighter md:block"
        style="font-size: 20vw; color: transparent; -webkit-text-stroke: 2px rgba(138, 234, 255, 0.14);"
        aria-hidden="true">Menu</span>

  {{-- Panel putih kiri --}}
  <div class="absolute inset-y-0 left-0 hidden w-[28vw] overflow-hidden bg-paper md:block"
       style="clip-path: polygon(0 0, 100% 0, 88% 100%, 0 100%);">

    {{-- Kata vertikal besar, sengaja terpotong --}}
    <div class="absolute inset-0 flex items-center justify-center">
      <span class="font-display font-black uppercase italic leading-none tracking-tighter text-ink"
            style="writing-mode: vertical-rl; transform: rotate(180deg); font-size: 15vh;">
        Portfolio
      </span>
    </div>

    {{-- Kotak status --}}
    <div class="absolute left-6 top-6 z-10 -skew-x-6 border border-ink bg-paper px-4 py-2 text-ink">
      <p class="font-display text-3xl font-black italic leading-none">Hasybi</p>
      <p class="mt-1 text-[11px] italic">Student · Web Developer</p>
    </div>
  </div>

  {{-- Tanggal dan waktu --}}
  <div class="absolute left-[34vw] top-6 z-10 hidden -rotate-3 font-display font-black italic text-paper md:block">
    <p class="flex items-end gap-2 leading-none tracking-tighter">
      <span id="clock-date" class="text-5xl">--/--</span>
      <span id="clock-day" class="text-xl text-cyan">---</span>
    </p>
    <p id="clock-part" class="text-sm text-foam">---</p>
  </div>

  {{-- Bingkai sosial --}}
  @php
    $socials = [
      ['GH', 'GitHub',    'https://github.com/HasybiMiM'],
      ['IG', 'Instagram', 'https://www.instagram.com/hasybimim/'],
      ['IN', 'LinkedIn',  'https://www.linkedin.com/in/hasybi-mim-a895003a9/'],
    ];
  @endphp

  <ul class="absolute right-6 top-6 z-10 hidden flex-col gap-3 md:flex">
    @foreach ($socials as $s)
      <li>
        <a href="{{ $s[2] }}" target="_blank" rel="noopener" aria-label="{{ $s[1] }}" class="social-frame">
          <span>{{ $s[0] }}</span><i></i>
        </a>
      </li>
    @endforeach
  </ul>

  {{-- Menu --}}

    @php
    $menu = [
      'about'    => ['About',    'Profil dan latar belakangku'],
      'projects' => ['Projects', 'Proyek yang pernah kubuat'],
      'skills'   => ['Skills',   'Kemampuan dan levelnya'],
      'certificates' => ['Certificates',    'Sertifikat dan pencapaian'],
      'contact'  => ['Contact',  'Hubungi dan temukan aku'],
    ];
  @endphp

  <nav class="flex min-h-screen items-center pl-8 md:pl-[27vw]" style="position: relative; z-index: 5;">
    <ul class="menu-list font-display -rotate-6 font-black uppercase italic tracking-tighter">
      @foreach ($menu as $route => [$label, $desc])
        <li>
          <a href="{{ route($route) }}" data-menu-item data-desc="{{ $desc }}" class="menu-item">{{ $label }}</a>
        </li>
      @endforeach
    </ul>
  </nav>

  {{-- Keterangan pojok kanan bawah --}}
  <div class="absolute bottom-8 right-10 z-10 hidden text-right md:block">
    <p id="menu-title" class="font-display text-3xl font-black italic text-paper">About</p>
    <div class="my-1 ml-auto h-px w-64 bg-paper/70"></div>
    <p id="menu-desc" class="text-sm italic text-foam">Profil dan latar belakangku</p>
    <p class="mt-4 flex items-center justify-end gap-3 font-display text-base font-black italic text-paper">
      <span><kbd class="rounded-full border border-paper px-2 text-xs not-italic">↑↓</kbd> Move</span>
      <span><kbd class="rounded-full border border-paper px-2 text-xs not-italic">Enter</kbd> Confirm</span>
    </p>
  </div>

</main>
@endsection