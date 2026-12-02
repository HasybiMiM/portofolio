@extends('layouts.app')

@section('title', 'Certificates')

@section('content')
@php
  // ===== Edit data di sini =====
  // file       : nama file di folder public/certificates/ (file yang belum ada tidak apa-apa)
  // id         : nomor/ID sertifikat (opsional)
  // credential : link verifikasi online (opsional)
  // issuer/year: isi kalau sudah tahu, biarkan null kalau belum
  $certs = [
    [
      'title'      => 'Ziyadah 30 Juz',
      'issuer'     => null,
      'year'       => '2022',
      'category'   => 'Hafalan',
      'id'         => null,
      'file'       => 'sertifikat/Certificate of Memorization of 30 Juz - Hasybi.pdf',
      'credential' => null,
    ],
    [
      'title'      => 'PKL PT Neuronworks',
      'issuer'     => 'PT Neuronworks',
      'year'       => '2026',
      'category'   => 'Magang',
      'id'         => null,
      'file'       => 'sertifikat/Internship Certificate - Hasybi.pdf',
      'credential' => null,
    ],
    [
      'title'      => 'Pelatihan Junior Programming',
      'issuer'     => null,
      'year'       => null,
      'category'   => 'Programming',
      'id'         => null,
      'file'       => 'sertifikat/Web Programming Competency Certificate - Hasybi.pdf',
      'credential' => null,
    ],
    [
      'title'      => 'C++ Programming',
      'issuer'     => null,
      'year'       => null,
      'category'   => 'Programming',
      'id'         => null,
      'file'       => 'sertifikat/C++ Programming.pdf',
      'credential' => null,
    ],
    [
      'title'      => 'ChatGPT for Digital Marketing',
      'issuer'     => null,
      'year'       => null,
      'category'   => 'Digital',
      'id'         => null,
      'file'       => 'sertifikat/ChatGPT for Digital Marketing.pdf',
      'credential' => null,
    ],
    [
      'title'      => 'Basics of Web Scraping with Beautiful Soup for Beginner',
      'issuer'     => null,
      'year'       => null,
      'category'   => 'Programming',
      'id'         => null,
      'file'       => 'sertifikat/Web Scraping.pdf',
      'credential' => null,
    ],
  ];

  $categories = array_values(array_unique(array_column($certs, 'category')));
@endphp

<x-screen title="Certificates" sub="Sertifikat">

  {{-- Filter --}}
  <div class="mb-8 flex flex-wrap items-center gap-3">
    <button type="button" data-filter="all" aria-pressed="true" class="filter-btn">Semua</button>
    @foreach ($categories as $cat)
      <button type="button" data-filter="{{ $cat }}" aria-pressed="false" class="filter-btn">{{ $cat }}</button>
    @endforeach
    <span class="ml-auto text-sm italic text-foam">{{ count($certs) }} sertifikat</span>
  </div>

  {{-- Kartu --}}
  <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($certs as $c)
      @php
        $hasFile = !empty($c['file']) && file_exists(public_path($c['file']));
        $ext     = $hasFile ? strtolower(pathinfo($c['file'], PATHINFO_EXTENSION)) : null;
        $isImage = $hasFile && in_array($ext, ['jpg', 'jpeg', 'png', 'webp']);
        $url     = $c['credential'] ?: ($hasFile ? asset($c['file']) : null);
        $meta    = collect([$c['issuer'], $c['year']])->filter()->implode(' · ');
      @endphp

      <li data-cert="{{ $c['category'] }}">
        <article class="panel cert-card flex h-full flex-col">

          <div class="relative aspect-[4/3] overflow-hidden bg-linear-to-br from-cyan to-deep">
            @if ($isImage)
              <img src="{{ asset($c['file']) }}" alt="Sertifikat {{ $c['title'] }}" class="h-full w-full object-cover" loading="lazy">
            @else
              <span class="absolute inset-0 flex items-center justify-center font-display text-8xl font-black italic text-paper/30">
                {{ $ext === 'pdf' ? 'PDF' : strtoupper(mb_substr($c['title'], 0, 1)) }}
              </span>
            @endif
            <span class="tag absolute left-0 top-3 text-xs">{{ $c['category'] }}</span>
          </div>

          <div class="flex flex-1 flex-col gap-1 p-5">
            <h2 class="font-display text-xl font-black uppercase italic leading-tight tracking-tighter">{{ $c['title'] }}</h2>
            @if ($meta)
              <p class="text-sm">{{ $meta }}</p>
            @endif
            @if (!empty($c['id']))
              <p class="text-xs italic text-ink/60">ID: {{ $c['id'] }}</p>
            @endif

            @if ($url)
              <a href="{{ $url }}" target="_blank" rel="noopener" class="btn btn-alt mt-4 w-fit text-sm">Lihat</a>
            @endif
          </div>

        </article>
      </li>
    @endforeach
  </ul>

</x-screen>
@endsection