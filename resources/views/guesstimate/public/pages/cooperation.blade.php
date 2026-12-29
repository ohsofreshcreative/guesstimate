{{-- „Perspektywa dalszej współpracy”: cztery równoległe obszary współpracy (bez chronologii) w kolumnach jak pakiety support:
     pasek statusu, numer i ikona filaru w kolorze OhSoFresh, nazwa, status z ikoną, lista konkretnych punktów.
     Dane: $doc['cooperation'] (Cooperation::present), wstęp: $page['html']. --}}
@php
  $cooperation = $doc['cooperation'] ?? ['areas' => [], 'note' => ''];
  // Stały kolor i ikona filaru — kolory w kolejności gradientu OhSoFresh.
  $colors = ['build' => 'text-orange', 'care' => 'text-flame', 'grow' => 'text-magenta', 'transform' => 'text-violet'];
  $icons = [
    'build' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><path d="M14 17.5h7M17.5 14v7"/>',
    'care' => '<path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
    'grow' => '<path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/>',
    'transform' => '<path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>',
  ];
  // Status: pasek nad kolumną (gradient → pomarańcz → linia), ikona i siła opisu; potencjalny obszar jest wyciszony.
  $styles = [
    'scope' => ['bar' => 'osf-gradient', 'label' => 'font-bold', 'mark' => 'text-orange', 'icon' => '<path d="M5 12.5l4.5 4.5L19 7"/>', 'points' => ''],
    'recommended' => ['bar' => 'bg-orange', 'label' => 'font-bold text-orange', 'mark' => 'text-orange', 'icon' => '<path d="M5 12h14M13 6l6 6-6 6"/>', 'points' => ''],
    'potential' => ['bar' => 'bg-night-line', 'label' => 'text-paper-soft', 'mark' => 'text-paper-muted', 'icon' => '<circle cx="12" cy="12" r="7.5" stroke-dasharray="3 3"/>', 'points' => 'text-paper-soft'],
  ];
  $grid = [1 => 'sheet:grid-cols-1', 2 => 'md:grid-cols-2 sheet:grid-cols-2', 3 => 'md:grid-cols-3 sheet:grid-cols-3', 4 => 'md:grid-cols-2 sheet:grid-cols-4'][count($cooperation['areas'])] ?? '';
@endphp
<div class="osf-pad osf-column">
  <img src="{{ $logo }}" alt="OhSoFresh Creative" class="osf-logo self-start">
  <div class="osf-center">
    @include('guesstimate.public.partials.heading', ['page' => $page, 'edit' => $edit, 'class' => 'mt-5'])
    <div data-flow-body>
      @if (! empty($page['html']))
        <div class="osf-prose osf-t-base mt-3 max-w-4xl" {{ $edit('html') }}>{!! $page['html'] !!}</div>
      @endif
      @if ($cooperation['areas'])
        <ol class="mt-8 grid osf-gap-lg {{ $grid }}" aria-label="Obszary współpracy" {{ $edit('cooperation') }}>
          @foreach ($cooperation['areas'] as $area)
            @php
              $style = $styles[$area['status']];
              $color = $colors[$area['key']];
            @endphp
            <li @class(['flex min-w-0 flex-col', 'sheet:border-l sheet:border-night-line sheet:pl-6' => ! $loop->first])>
              <span class="block h-1 rounded-full {{ $style['bar'] }}" aria-hidden="true"></span>
              <div class="mt-5 flex items-center justify-between gap-3 {{ $color }}" aria-hidden="true">
                <span class="osf-t-3xl font-bold">{{ $area['number'] }}</span>
                <svg class="size-9 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$area['key']] !!}</svg>
              </div>
              <h3 class="osf-t-xl mt-2 font-bold">{{ $area['name'] }}</h3>
              <p class="osf-t-sm mt-2 flex items-center gap-2 {{ $style['label'] }}">
                <svg class="size-5 shrink-0 {{ $style['mark'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $style['icon'] !!}</svg>
                <span>{{ $area['status_label'] }}</span>
              </p>
              <ul class="osf-t-sm mt-4 space-y-2 border-t border-night-line pt-4 {{ $style['points'] }}">
                @foreach ($area['points'] as $point)
                  <li class="flex gap-2">
                    <svg class="mt-1 size-4 shrink-0 {{ $color }}" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                      <path d="M6 8l11 12L6 32" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M20 8l11 12-11 12" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{ $point }}</span>
                  </li>
                @endforeach
              </ul>
            </li>
          @endforeach
        </ol>
      @elseif ($editor)
        <p class="osf-t-sm mt-6 text-paper-muted" {{ $edit('cooperation') }}>Uzupełnij punkty obszarów w panelu.</p>
      @endif
      @if ($cooperation['note'] !== '')
        <p class="osf-t-sm mt-8 max-w-4xl whitespace-pre-line text-paper-muted" {{ $edit('cooperation_note') }}>{{ $cooperation['note'] }}</p>
      @endif
    </div>
  </div>
</div>
