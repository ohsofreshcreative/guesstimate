{{-- „Perspektywa dalszej współpracy”: cztery równoległe obszary współpracy (bez chronologii) jako kafelki z numerem filaru,
     znacznikiem statusu i listą konkretnych punktów. Dane: $doc['cooperation'] (Cooperation::present), wstęp: $page['html']. --}}
@php
  $cooperation = $doc['cooperation'] ?? ['areas' => [], 'note' => ''];
  // Status: górna krawędź kafelka, kolor numeru i punktów, znacznik.
  $styles = [
    'scope' => ['card' => 'border-green', 'accent' => 'text-green', 'badge' => 'bg-green/15 text-green', 'dot' => 'bg-green'],
    'recommended' => ['card' => 'border-orange', 'accent' => 'text-orange', 'badge' => 'bg-orange/15 text-orange', 'dot' => 'bg-orange'],
    'potential' => ['card' => 'border-night-line', 'accent' => 'text-paper-muted', 'badge' => 'border border-night-line text-paper-soft', 'dot' => 'border-2 border-paper-muted'],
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
        <ol class="mt-6 grid osf-gap {{ $grid }}" aria-label="Obszary współpracy" {{ $edit('cooperation') }}>
          @foreach ($cooperation['areas'] as $area)
            @php $style = $styles[$area['status']]; @endphp
            <li class="flex min-w-0 flex-col rounded-lg border-t-4 bg-night-raised/80 p-5 sheet:p-6 {{ $style['card'] }}">
              <p class="osf-t-sm font-bold {{ $style['accent'] }}" aria-hidden="true">{{ $area['number'] }}</p>
              <h3 class="osf-t-xl mt-1 font-bold">{{ $area['name'] }}</h3>
              <p class="osf-t-xs mt-3 flex items-center gap-2 self-start rounded-md px-2.5 py-1 font-bold {{ $style['badge'] }}">
                <span class="size-2 shrink-0 rounded-full {{ $style['dot'] }}" aria-hidden="true"></span>{{ $area['status_label'] }}
              </p>
              <ul class="osf-t-sm mt-5 space-y-2">
                @foreach ($area['points'] as $point)
                  <li class="flex gap-2"><span class="{{ $style['accent'] }}" aria-hidden="true">▪</span><span>{{ $point }}</span></li>
                @endforeach
              </ul>
            </li>
          @endforeach
        </ol>
      @elseif ($editor)
        <p class="osf-t-sm mt-6 text-paper-muted" {{ $edit('cooperation') }}>Uzupełnij punkty obszarów w panelu.</p>
      @endif
      @if ($cooperation['note'] !== '')
        <p class="osf-t-xs mt-5 max-w-4xl whitespace-pre-line text-paper-muted" {{ $edit('cooperation_note') }}>{{ $cooperation['note'] }}</p>
      @endif
    </div>
  </div>
</div>
