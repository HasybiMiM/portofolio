@extends('layouts.app')

@section('title', 'Contact')

@section('content')
@php
  // ===== Edit data di sini =====
  $email = 'hasybimim@gmail.com';

  $links = [
    ['name' => 'Email',     'handle' => $email,         'url' => 'mailto:' . $email],
    ['name' => 'GitHub',    'handle' => '@HasybiMiM',   'url' => 'https://github.com/HasybiMiM'],
    ['name' => 'LinkedIn',  'handle' => 'Hasybi MIM',    'url' => 'https://www.linkedin.com/in/hasybi-mim-a895003a9/'],
    ['name' => 'Instagram', 'handle' => '@hasybimim',    'url' => 'https://www.instagram.com/hasybimim'],
  ];
@endphp

<x-screen title="Contact" sub="Hubungi" no="05">
  <div class="grid items-start gap-12 lg:grid-cols-[1.3fr_1fr]">

    {{-- Tautan --}}
    <div>
      <p class="mb-6 max-w-md text-lg text-foam">
        Punya ide, proyek, atau pertanyaan? Hubungi lewat salah satu tautan di bawah, atau kirim pesan lewat form.
      </p>

      <ul>
        @foreach ($links as $i => $l)
          <li>
            <a href="{{ $l['url'] }}" @unless (str_starts_with($l['url'], 'mailto:')) target="_blank" rel="noopener" @endunless class="hot-link">
              <span class="no">{{ sprintf('%02d', $i + 1) }}</span>
              <span class="nm">{{ $l['name'] }}</span>
              <span class="hd">{{ $l['handle'] }}</span>
              <span class="ar">→</span>
            </a>
          </li>
        @endforeach
      </ul>
    </div>

    {{-- Form: membuka aplikasi email dengan pesan terisi --}}
    <form id="contact-form" data-email="{{ $email }}" class="form-card flex flex-col gap-5">
      <h2 class="label">Kirim pesan</h2>

      <label>Nama
        <input type="text" name="name" required class="field-line">
      </label>
      <label>Email
        <input type="email" name="email" required class="field-line">
      </label>
      <label>Pesan
        <textarea name="message" rows="4" required class="field-line"></textarea>
      </label>

      <button type="submit" class="btn btn-alt w-fit text-lg">Send</button>
    </form>

  </div>
</x-screen>
@endsection