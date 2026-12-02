@extends('layouts.app')

@section('title', 'Contact')

@section('content')
@php
  // ===== Ganti dengan datamu =====
  $email = 'hasybimim@gmail.com';

  $links = [
    ['code' => '@',  'name' => 'Email',     'handle' => $email,         'url' => 'mailto:' . $email],
    ['code' => 'GH', 'name' => 'GitHub',    'handle' => '@HasybiMiM',    'url' => 'https://github.com/HasybiMiM'],
    ['code' => 'IN', 'name' => 'LinkedIn',  'handle' => 'hasybi mim',    'url' => 'https://www.linkedin.com/in/hasybi-mim-a895003a9/'],
    ['code' => 'IG', 'name' => 'Instagram', 'handle' => '@hasybimim',    'url' => 'https://www.instagram.com/hasybimim/'],
  ];
@endphp

<x-screen title="Contact" sub="Hubungi">
  <div class="grid items-start gap-10 md:grid-cols-[1.2fr_1fr]">

    {{-- Form: membuka aplikasi email dengan pesan terisi --}}
    <form id="contact-form" data-email="{{ $email }}" class="panel flex flex-col gap-4 p-6">
      <p class="tag w-fit">Kirim pesan</p>

      <label class="flex flex-col gap-1 text-sm font-bold italic">Nama
        <input type="text" name="name" required class="field font-normal not-italic">
      </label>
      <label class="flex flex-col gap-1 text-sm font-bold italic">Email
        <input type="email" name="email" required class="field font-normal not-italic">
      </label>
      <label class="flex flex-col gap-1 text-sm font-bold italic">Pesan
        <textarea name="message" rows="5" required class="field font-normal not-italic"></textarea>
      </label>

      <button type="submit" class="btn btn-alt w-fit text-lg">Send</button>
    </form>

    {{-- Tautan --}}
    <ul class="flex flex-col gap-3">
      @foreach ($links as $l)
        <li>
          <a href="{{ $l['url'] }}" @unless (str_starts_with($l['url'], 'mailto:')) target="_blank" rel="noopener" @endunless class="link-card">
            <b>{{ $l['code'] }}</b>
            <span>
              <strong>{{ $l['name'] }}</strong>
              <small>{{ $l['handle'] }}</small>
            </span>
            <em>→</em>
          </a>
        </li>
      @endforeach
    </ul>

  </div>
</x-screen>
@endsection