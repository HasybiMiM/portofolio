@extends('layouts.app')

@section('title', 'Skills')

@section('content')
@php
  // ===== Edit data di sini (level 1-5, sesuaikan dengan kemampuanmu) =====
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
      'Git & GitHub'  => 3,
      'Web Scraping'  => 2,
      'ChatGPT'       => 2,
    ],
  ];

  $learning = ['Laravel', 'Flutter'];
@endphp

<x-screen title="Skills" sub="Kemampuan">
  <div class="grid gap-6 md:grid-cols-3">
    @foreach ($groups as $group => $skills)
      <section class="glass p-5">
        <h2 class="tag mb-5 text-lg">{{ $group }}</h2>

        <ul class="flex flex-col gap-5">
          @foreach ($skills as $skill => $level)
            <li>
              <div class="mb-1 flex items-end justify-between gap-2">
                <span class="font-display text-lg font-black uppercase italic leading-none">{{ $skill }}</span>
                <span class="text-xs italic text-foam">Lv {{ $level }} · {{ $ranks[$level] }}</span>
              </div>
              <div class="flex gap-1.5" role="img" aria-label="{{ $skill }}: level {{ $level }} dari 5">
                @for ($i = 1; $i <= 5; $i++)
                  <span class="pip {{ $i <= $level ? 'on' : '' }}" style="--i: {{ $i }}"></span>
                @endfor
              </div>
            </li>
          @endforeach
        </ul>
      </section>
    @endforeach
  </div>

  <div class="mt-10">
    <h2 class="mb-3 font-display text-sm font-black uppercase italic text-foam">Sedang dipelajari</h2>
    <ul class="flex flex-wrap gap-2">
      @foreach ($learning as $item)
        <li class="chip">{{ $item }}</li>
      @endforeach
    </ul>
  </div>
</x-screen>
@endsection