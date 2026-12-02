@extends('layouts.app')

@section('title', 'About')

@section('content')
@php
  // ===== Edit data di sini =====
  $name     = 'Hasybi';
  $tagline  = 'Mahasiswa Informatika · Pembelajar Pemrograman';
  $bio      = 'Mahasiswa semester 1 Teknik Informatika di UIN Sunan Gunung Djati Bandung. Sedang belajar membangun aplikasi lewat proyek C++, aplikasi parkir sekolah, dan game, serta pernah menjalani PKL di PT Neuronworks.';
  $photo    = 'images/foto.jpg'; // contoh: 'images/foto.jpg' (file ditaruh di folder public/images)
  $facts    = [
    'Kampus'   => 'UIN Sunan Gunung Djati Bandung',
    'Jurusan'  => 'Teknik Informatika',
    'Semester' => '1',
  ];
  $interests = ['C++', 'Pengembangan Game', 'Aplikasi Mobile', 'Web Development'];
  $timeline = [
    ['2022', 'Khatam Ziyadah 30 Juz', 'Menyelesaikan program ziyadah 30 juz.'],
    ['2026', 'PKL di PT Neuronworks', 'Menjalani praktik kerja lapangan di PT Neuronworks.'],
  ];
@endphp

<x-screen title="About" sub="Profil">
  <div class="grid items-start gap-10 md:grid-cols-[minmax(14rem,20rem)_1fr]">

    {{-- Potret --}}
    <div class="mx-auto w-full max-w-xs">
      <div style="filter: drop-shadow(10px 10px 0 rgba(4, 18, 95, 0.75));">
        <div class="aspect-[3/4] overflow-hidden bg-linear-to-br from-cyan to-deep"
             style="clip-path: polygon(0 0, 100% 0, 100% 90%, 88% 100%, 0 100%);">
          @if ($photo && file_exists(public_path($photo)))
            <img src="{{ asset($photo) }}" alt="Foto {{ $name }}" class="h-full w-full object-cover">
          @else
            <span class="flex h-full items-center justify-center font-display text-9xl font-black italic text-paper/30">
              {{ strtoupper(mb_substr($name, 0, 1)) }}
            </span>
          @endif
        </div>
      </div>
      <p class="tag mt-6 text-2xl">{{ $name }}</p>
    </div>

    {{-- Isi --}}
    <div class="flex flex-col gap-8">
      <p class="tag w-fit text-xl sm:text-2xl">{{ $tagline }}</p>

      <div class="panel p-6">
        <p class="text-lg leading-relaxed">{{ $bio }}</p>
      </div>

      <dl class="grid grid-cols-2 gap-4">
        @foreach ($facts as $label => $value)
          <div class="glass px-4 py-3 {{ $loop->first ? 'col-span-2' : '' }}">
            <dt class="text-xs italic text-foam">{{ $label }}</dt>
            <dd class="font-display text-lg font-black uppercase italic leading-tight">{{ $value }}</dd>
          </div>
        @endforeach
      </dl>

      <div>
        <h2 class="mb-3 font-display text-sm font-black uppercase italic text-foam">Minat</h2>
        <ul class="flex flex-wrap gap-2">
          @foreach ($interests as $i)
            <li class="chip">{{ $i }}</li>
          @endforeach
        </ul>
      </div>

      <div>
        <h2 class="mb-4 font-display text-sm font-black uppercase italic text-foam">Pencapaian</h2>
        <ol class="relative flex flex-col gap-5 border-l-2 border-cyan/40 pl-6">
          @foreach ($timeline as [$year, $title, $desc])
            <li class="relative">
              <span class="absolute -left-[1.95rem] top-1.5 h-3 w-3 -skew-x-12 bg-cyan"></span>
              <p class="text-xs font-bold italic text-foam">{{ $year }}</p>
              <p class="font-display text-lg font-black uppercase italic">{{ $title }}</p>
              <p class="text-sm text-paper/80">{{ $desc }}</p>
            </li>
          @endforeach
        </ol>
      </div>
    </div>

  </div>
</x-screen>
@endsection