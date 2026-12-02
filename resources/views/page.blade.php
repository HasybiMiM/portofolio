@extends('layouts.app')

@section('title', $title)

@section('content')
<main class="flex min-h-screen flex-col justify-center px-8 md:px-24">
  <h1 class="font-display text-6xl font-black uppercase italic tracking-tighter text-cyan md:text-8xl">
    {{ $title }}
  </h1>
  <p class="mt-4 text-foam">Halaman ini masih kosong.</p>
  <a href="{{ route('home') }}" class="mt-8 w-fit bg-paper px-4 py-2 font-display font-black uppercase italic text-ink">
    Back
  </a>
</main>
@endsection