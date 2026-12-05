@extends('layouts.app')

@section('title', 'Projects')

@section('content')
@php
  // ===== Edit data di sini =====
  $projects = [
    [
      'title' => 'File Organizer',
      'type'  => 'Aplikasi',
      'year'  => '2026',
      'desc'  => 'Aplikasi C++ untuk merapikan folder dan file.',
      'tech'  => ['C++'],
      'demo'  => null,
      'repo'  => 'https://github.com/HasybiMiM/FileOrganizer',
      'image' => null,
    ],
    [
      'title' => 'Untitled Mining Game',
      'type'  => 'Game',
      'year'  => '2026',
      'desc'  => 'Game bertema pertambangan (mining) di Roblox.',
      'tech'  => ['Roblox', 'Lua'], // isi teknologi/engine, contoh: ['Unity', 'C#']
      'demo'  => null,
      'repo'  => 'https://github.com/Asynccccc/untitled-mining-game',
      'image' => null,
    ],
    [
      'title' => 'Sistem Parkir Sekolah',
      'type'  => 'Aplikasi Multi-platform',
      'year'  => '2026',
      'desc'  => 'Sistem parkir untuk Teaching Factory, dikembangkan untuk kebutuhan internal sekolah dan edukasi agar pengelolaan parkir lebih efisien.',
      'tech'  => ['Flutter', 'Supabase'],
      'demo'  => null,
      'repo'  => 'https://github.com/ArvaRasendriya/SistemParkirSekolah',
      'image' => null,
    ],
  ];
@endphp

<x-screen title="Projects" sub="Karya" no="02">
  <div class="grid items-start gap-10 md:grid-cols-[minmax(16rem,22rem)_1fr]">

    {{-- Daftar --}}
    <ul class="font-display flex flex-col gap-1 font-black uppercase italic tracking-tighter">
      @foreach ($projects as $i => $p)
        <li>
          <button type="button" data-project="{{ $i }}"
                  class="project-tab flex w-full items-baseline gap-3 px-5 py-3 text-left text-cyan">
            <span class="text-xs opacity-70">{{ sprintf('%02d', $i + 1) }}</span>
            <span class="text-2xl leading-none sm:text-3xl">{{ $p['title'] }}</span>
          </button>
        </li>
      @endforeach
    </ul>

    {{-- Poster --}}
    <div class="poster-wrap">
      @foreach ($projects as $i => $p)
        <article data-project-panel="{{ $i }}" class="poster hidden flex-col">

          <div class="poster-media">
            @if (!empty($p['image']) && file_exists(public_path($p['image'])))
              <img src="{{ asset($p['image']) }}" alt="{{ $p['title'] }}" class="h-full w-full object-cover">
            @else
              <span class="poster-num">{{ sprintf('%02d', $i + 1) }}</span>
            @endif
            <span class="tag absolute left-0 top-4 text-sm">{{ $p['type'] }} · {{ $p['year'] }}</span>
          </div>

          <div class="poster-body flex flex-col gap-4">
            <h2 class="poster-title">{{ $p['title'] }}</h2>
            <p class="leading-relaxed text-paper/90">{{ $p['desc'] }}</p>

            @if (!empty($p['tech']))
              <ul class="flex flex-wrap gap-2">
                @foreach ($p['tech'] as $t)
                  <li class="chip">{{ $t }}</li>
                @endforeach
              </ul>
            @endif

            <div class="flex flex-wrap gap-3 pt-2">
              @if (!empty($p['demo']))
                <a href="{{ $p['demo'] }}" target="_blank" rel="noopener" class="btn btn-alt">Demo</a>
              @endif
              @if (!empty($p['repo']))
                <a href="{{ $p['repo'] }}" target="_blank" rel="noopener" class="btn">Repo</a>
              @endif
            </div>
          </div>

        </article>
      @endforeach
    </div>

  </div>
</x-screen>
@endsection