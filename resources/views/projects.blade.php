@extends('layouts.app')

@section('title', 'Projects')

@section('content')
@php
  // ===== Edit data di sini =====
  // 'image' => path di folder public, contoh 'images/proyek1.png' (null kalau belum ada)
  // 'demo'  => URL demo, null kalau tidak ada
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
      'desc'  => 'Game bertema pertambangan (mining).',
      'tech'  => [], // isi teknologi/engine yang dipakai, contoh: ['Unity', 'C#']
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

<x-screen title="Projects" sub="Karya">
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

    {{-- Detail --}}
    <div class="panel p-6">
      @foreach ($projects as $i => $p)
        <article data-project-panel="{{ $i }}" class="hidden flex-col gap-4">

          <div class="relative aspect-video overflow-hidden bg-linear-to-br from-deep to-abyss">
            @if (!empty($p['image']) && file_exists(public_path($p['image'])))
              <img src="{{ asset($p['image']) }}" alt="{{ $p['title'] }}" class="h-full w-full object-cover">
            @else
              <span class="absolute inset-0 flex items-center justify-center font-display text-8xl font-black italic text-paper/15">
                {{ sprintf('%02d', $i + 1) }}
              </span>
            @endif
            <span class="tag absolute left-0 top-4 text-sm">{{ $p['type'] }} · {{ $p['year'] }}</span>
          </div>

          <h2 class="font-display text-3xl font-black uppercase italic tracking-tighter">{{ $p['title'] }}</h2>
          <p class="leading-relaxed">{{ $p['desc'] }}</p>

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

        </article>
      @endforeach
    </div>

  </div>
</x-screen>
@endsection