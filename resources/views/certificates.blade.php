@extends('layouts.app')

@section('title', 'Certificates')

@section('content')
@php
  // ===== Edit data di sini =====
  // file       : path di folder public/ (PDF, JPG, PNG, atau WEBP)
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

  // Folder gambar pratinjau untuk sertifikat PDF (nama gambar = nama PDF, ekstensi .jpg/.png/.webp)
  $thumbDir = 'sertifikat/thumbs';

  $categories = array_values(array_unique(array_column($certs, 'category')));
  $palette    = ['#18c8ff', '#8aeaff', '#3f8cff', '#ffffff', '#9a8cff'];

  // asset() yang aman untuk nama file berspasi
  $assetUrl = fn ($path) => asset(implode('/', array_map('rawurlencode', explode('/', $path))));
@endphp

<x-screen title="Certificates" sub="Sertifikat" no="04">

  {{-- Filter --}}
  <div class="mb-8 flex flex-wrap items-center gap-3">
    <button type="button" data-filter="all" aria-pressed="true" class="filter-btn">Semua</button>
    @foreach ($categories as $cat)
      <button type="button" data-filter="{{ $cat }}" aria-pressed="false" class="filter-btn">{{ $cat }}</button>
    @endforeach
    <span class="ml-auto text-sm italic text-foam">{{ count($certs) }} sertifikat</span>
  </div>

  {{-- Kartu --}}
  <ul class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($certs as $idx => $c)
      @php
        $hasFile = !empty($c['file']) && file_exists(public_path($c['file']));
        $ext     = $hasFile ? strtolower(pathinfo($c['file'], PATHINFO_EXTENSION)) : null;
        $isImage = $hasFile && in_array($ext, ['jpg', 'jpeg', 'png', 'webp']);

        // Gambar pratinjau: file itu sendiri kalau gambar, atau gambar di folder thumbs untuk PDF
        $thumb = $isImage ? $c['file'] : null;
        if ($hasFile && !$isImage) {
          $base = pathinfo($c['file'], PATHINFO_FILENAME);
          foreach (['jpg', 'jpeg', 'png', 'webp'] as $e) {
            if (file_exists(public_path("{$thumbDir}/{$base}.{$e}"))) {
              $thumb = "{$thumbDir}/{$base}.{$e}";
              break;
            }
          }
        }

        $url  = $c['credential'] ?: ($hasFile ? $assetUrl($c['file']) : null);
        $meta = collect([$c['issuer'], $c['year']])->filter()->implode(' · ');
        $cc   = $palette[array_search($c['category'], $categories) % count($palette)];
      @endphp

      <li data-cert="{{ $c['category'] }}">
        <article class="cert" style="--cc: {{ $cc }}">

          <div class="cert-media">
            @if ($thumb)
              <img src="{{ $assetUrl($thumb) }}" alt="Sertifikat {{ $c['title'] }}" class="h-full w-full object-cover object-top" loading="lazy">
            @else
              <span class="absolute inset-0 flex items-center justify-center font-display text-8xl font-black italic text-paper/30">
                {{ $ext === 'pdf' ? 'PDF' : strtoupper(mb_substr($c['title'], 0, 1)) }}
              </span>
            @endif
            <span class="cert-no">{{ sprintf('%02d', $idx + 1) }}</span>
            <span class="tag absolute left-0 top-3 text-xs">{{ $c['category'] }}</span>
          </div>

          <div class="flex flex-1 flex-col gap-1 p-5 pt-3">
            <h2 class="cert-title">{{ $c['title'] }}</h2>
            @if ($meta)
              <p class="text-sm text-foam">{{ $meta }}</p>
            @endif
            @if (!empty($c['id']))
              <p class="text-xs italic text-paper/60">ID: {{ $c['id'] }}</p>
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