@props(['title', 'sub' => '', 'no' => '01'])

<main class="screen">
  <span class="ghost" aria-hidden="true">{{ $title }}</span>
  <span class="page-no" aria-hidden="true">{{ $no }}</span>

  <div class="screen-head-wrap">
    <header class="screen-head">
      <p class="crumb">Menu / {{ $title }}</p>
      <h1 class="font-display text-[length:clamp(2.5rem,6vw,5rem)] font-black uppercase italic leading-[0.95] tracking-tighter">{{ $title }}</h1>
      @if ($sub)
        <p class="text-xs italic">{{ $sub }}</p>
      @endif
    </header>
  </div>

  <div class="screen-body">
    {{ $slot }}
  </div>

  <a href="{{ route('home') }}" data-back class="cmd-back" aria-label="Kembali ke menu">
    <kbd>Esc</kbd> Back
  </a>
</main>