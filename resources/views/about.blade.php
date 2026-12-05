@extends('layouts.app')

@section('title', 'About')

@section('content')
@php
  // ===== Edit data di sini =====
  $name     = 'Hasybi';
  $tagline  = 'Hasybi Muhammad Irfan Maulana ';
  $bio      = 'Mahasiswa semester 1 Teknik Informatika di UIN Sunan Gunung Djati Bandung. Sedang belajar membangun aplikasi lewat proyek C++, aplikasi parkir sekolah, dan game, serta pernah menjalani PKL di PT Neuronworks.';
  $photo    = 'images/foto.jpg'; // contoh: 'images/foto.jpg' (file di folder public/images)
  $stats    = [['Semester', '1'], ['Proyek', '3'], ['Sertifikat', '6']];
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

<x-screen title="About" sub="Profil" no="01">
  <div class="grid items-start gap-12 md:grid-cols-[minmax(15rem,22rem)_1fr]">

    {{-- Kiri: potret + nama + statistik --}}
    <div>
      <div class="portrait">
        <div class="portrait-img aspect-[3/4] overflow-hidden bg-linear-to-br from-cyan to-deep"
             style="clip-path: polygon(0 0, 100% 0, 100% 92%, 86% 100%, 0 100%);">
          @if ($photo && file_exists(public_path($photo)))
            <img src="{{ asset($photo) }}" alt="Foto {{ $name }}" class="h-full w-full object-cover">
          @else
            <span class="flex h-full items-center justify-center font-display text-9xl font-black italic text-paper/30">
              {{ strtoupper(mb_substr($name, 0, 1)) }}
            </span>
          @endif
        </div>
      </div>

      <p class="name-big">{{ $name }}</p>

      <ul class="mt-6 flex flex-wrap gap-3">
        @foreach ($stats as [$label, $value])
          <li class="stat"><b>{{ $value }}</b><span>{{ $label }}</span></li>
        @endforeach
      </ul>
    </div>

    {{-- Kanan --}}
    <div class="flex flex-col gap-10">
      <p class="tag w-fit text-xl sm:text-2xl">{{ $tagline }}</p>

      <p class="speech">{{ $bio }}</p>

      <section>
        <h2 class="label">Data diri</h2>
        <dl>
          @foreach ($facts as $label => $value)
            <div class="fact">
              <dt>{{ $label }}</dt>
              <dd>{{ $value }}</dd>
            </div>
          @endforeach
        </dl>
      </section>

      <section>
        <h2 class="label">Minat</h2>
        <ul class="flex flex-wrap gap-2">
          @foreach ($interests as $i)
            <li class="chip">{{ $i }}</li>
          @endforeach
        </ul>
      </section>

      <section>
        <h2 class="label">Pencapaian</h2>
        <ol class="flex flex-col gap-6">
          @foreach ($timeline as [$year, $title, $desc])
            <li class="milestone">
              <span class="yr">{{ $year }}</span>
              <div>
                <p class="font-display text-lg font-black uppercase italic">{{ $title }}</p>
                <p class="text-sm text-paper/80">{{ $desc }}</p>
              </div>
            </li>
          @endforeach
        </ol>
      </section>
    </div>

  </div>
</x-screen>
@endsection