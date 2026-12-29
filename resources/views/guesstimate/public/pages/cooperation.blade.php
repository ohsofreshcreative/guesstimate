{{-- „Perspektywa dalszej współpracy”: cztery równoległe obszary współpracy (bez chronologii) w kolumnach jak pakiety support:
     numer filaru w kolorze OhSoFresh, nazwa, pasek i opis statusu, lista konkretnych punktów.
     Dane: $doc['cooperation'] (Cooperation::present), wstęp: $page['html']. --}}
@php
  $cooperation = $doc['cooperation'] ?? ['areas' => [], 'note' => ''];
  // Stały kolor filaru — kolejność gradientu OhSoFresh.
  $colors = ['build' => 'text-orange', 'care' => 'text-flame', 'grow' => 'text-magenta', 'transform' => 'text-violet'];
  // Status: pasek nad kolumną (gradient → pomarańcz → linia) i siła opisu; potencjalny obszar jest wyciszony.
  $styles = [
    'scope' => ['bar' => 'osf-gradient', 'label' => 'font-bold', 'points' => ''],
    'recommended' => ['bar' => 'bg-orange', 'label' => 'font-bold text-orange', 'points' => ''],
    'potential' => ['bar' => 'bg-night-line', 'label' => 'text-paper-muted', 'points' => 'text-paper-soft'],
  ];
  $grid = [1 => 'sheet:grid-cols-1', 2 => 'md:grid-cols-2 sheet:grid-cols-2', 3 => 'md:grid-cols-3 sheet:grid-cols-3', 4 => 'md:grid-cols-2 sheet:grid-cols-4'][count($cooperation['areas'])] ?? '';
@endphp
<div class="osf-pad osf-column">
  <img src="{{ $logo }}" alt="OhSoFresh Creative" class="osf-logo self-start">
  <div class="osf-center">
    @include('guesstimate.public.partials.heading', ['page' => $page, 'edit' => $edit, 'class' => 'mt-5'])
    <div data-flow-body>
      @if (! empty($page['html']))
        <div class="osf-prose osf-t-sm mt-3 max-w-4xl" {{ $edit('html') }}>{!! $page['html'] !!}</div>
      @endif
      @if ($cooperation['areas'])
        <ol class="mt-6 grid osf-gap-lg {{ $grid }}" aria-label="Obszary współpracy" {{ $edit('cooperation') }}>
          @foreach ($cooperation['areas'] as $area)
            @php $style = $styles[$area['status']]; @endphp
            <li @class(['flex min-w-0 flex-col', 'sheet:border-l sheet:border-night-line sheet:pl-6' => ! $loop->first])>
              <span class="block h-1 rounded-full {{ $style['bar'] }}" aria-hidden="true"></span>
              <p class="osf-t-3xl mt-5 font-bold {{ $colors[$area['key']] }}" aria-hidden="true">{{ $area['number'] }}</p>
              <h3 class="osf-t-xl mt-1 font-bold">{{ $area['name'] }}</h3>
              <p class="osf-t-xs mt-2 {{ $style['label'] }}">{{ $area['status_label'] }}</p>
              <ul class="osf-t-xs mt-4 space-y-1 {{ $style['points'] }}">
                @foreach ($area['points'] as $point)
                  <li class="flex gap-2"><span aria-hidden="true">▪</span><span>{{ $point }}</span></li>
                @endforeach
              </ul>
            </li>
          @endforeach
        </ol>
      @elseif ($editor)
        <p class="osf-t-sm mt-6 text-paper-muted" {{ $edit('cooperation') }}>Uzupełnij punkty obszarów w panelu.</p>
      @endif
      @if ($cooperation['note'] !== '')
        <p class="osf-t-xs mt-6 max-w-4xl whitespace-pre-line text-paper-muted" {{ $edit('cooperation_note') }}>{{ $cooperation['note'] }}</p>
      @endif
    </div>
  </div>
</div>
