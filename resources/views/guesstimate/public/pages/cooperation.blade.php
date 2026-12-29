{{-- „Perspektywa dalszej współpracy”: dwie usługi po wdrożeniu (pakiety support, transformacja cyfrowa) w kolumnach:
     ikona w kolorze OhSoFresh, nazwa, opis i punkty; rekomendowana usługa ma pasek z gradientem i znacznik „Rekomendujemy”.
     Dane: $doc['cooperation'] (Cooperation::present), wstęp: $page['html']. --}}
@php
  $cooperation = $doc['cooperation'] ?? ['areas' => [], 'note' => ''];
  $services = [
    'support' => ['color' => 'text-orange', 'icon' => '<path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>'],
    'transformation' => ['color' => 'text-magenta', 'icon' => '<path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>'],
  ];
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
        <ul @class(['mt-8 grid osf-gap-lg', 'md:grid-cols-2 sheet:grid-cols-2' => count($cooperation['areas']) > 1]) aria-label="Dalsza współpraca" {{ $edit('cooperation') }}>
          @foreach ($cooperation['areas'] as $area)
            @php $service = $services[$area['key']]; @endphp
            <li @class(['flex min-w-0 flex-col', 'sheet:border-l sheet:border-night-line sheet:pl-10' => ! $loop->first])>
              <span @class(['block h-1 rounded-full', 'osf-gradient' => $area['recommended'], 'bg-night-line' => ! $area['recommended']]) aria-hidden="true"></span>
              <div class="mt-6 flex items-center justify-between gap-4">
                <svg class="size-11 shrink-0 {{ $service['color'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $service['icon'] !!}</svg>
                @if ($area['recommended'])
                  <p class="osf-t-sm flex items-center gap-2 font-bold text-orange">
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7"/></svg>
                    {{ \App\Guesstimate\Document\Cooperation::RECOMMENDED_LABEL }}
                  </p>
                @endif
              </div>
              <h3 class="osf-t-3xl mt-5 font-bold">{{ $area['name'] }}</h3>
              @if ($area['description'] !== '')
                <p class="osf-t-base mt-3 whitespace-pre-line text-paper-soft">{{ $area['description'] }}</p>
              @endif
              @if ($area['points'])
                <ul class="osf-t-base mt-6 space-y-3 border-t border-night-line pt-6">
                  @foreach ($area['points'] as $point)
                    <li class="flex gap-3">
                      <svg class="mt-1 size-4 shrink-0 {{ $service['color'] }}" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                        <path d="M6 8l11 12L6 32" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M20 8l11 12-11 12" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                      <span>{{ $point }}</span>
                    </li>
                  @endforeach
                </ul>
              @endif
            </li>
          @endforeach
        </ul>
      @elseif ($editor)
        <p class="osf-t-sm mt-6 text-paper-muted" {{ $edit('cooperation') }}>Uzupełnij opisy usług w panelu.</p>
      @endif
      @if ($cooperation['note'] !== '')
        <p class="osf-t-sm mt-8 max-w-4xl whitespace-pre-line text-paper-muted" {{ $edit('cooperation_note') }}>{{ $cooperation['note'] }}</p>
      @endif
    </div>
  </div>
</div>
