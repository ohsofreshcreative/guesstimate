{{-- „Perspektywa dalszej współpracy”: dwie usługi po wdrożeniu (pakiety support, transformacja cyfrowa) w kolumnach bez tła
     (pasek z gradientem nad kolumną, pionowa linia na środku odstępu, kolumny tej samej szerokości; wspólna siatka subgrid — nagłówki, opisy i punkty zaczynają się
     na tej samej wysokości): ikona w kolorze OhSoFresh, nazwa, opis i punkty. Dane: $doc['cooperation'] (Cooperation::present), wstęp: $page['html']. --}}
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
        <div class="osf-prose osf-t-sm mt-3 max-w-4xl" {{ $edit('html') }}>{!! $page['html'] !!}</div>
      @endif
      @if ($cooperation['areas'])
        <ul @class(['mt-12 grid osf-gap-lg', 'md:grid-cols-2 sheet:grid-cols-2 sheet:gap-x-0' => count($cooperation['areas']) > 1]) aria-label="Dalsza współpraca" {{ $edit('cooperation') }}>
          @foreach ($cooperation['areas'] as $area)
            @php $service = $services[$area['key']]; @endphp
            <li @class(['row-span-4 grid min-w-0 grid-rows-subgrid gap-y-0', 'sheet:pr-8' => ! $loop->last, 'sheet:border-l sheet:border-night-line sheet:pl-8' => ! $loop->first])>
              <span class="block h-1 rounded-full osf-gradient" aria-hidden="true"></span>
              <div class="mt-5 flex items-center gap-3">
                <svg class="size-8 shrink-0 {{ $service['color'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $service['icon'] !!}</svg>
                <h3 class="osf-t-xl font-bold">{{ $area['name'] }}</h3>
              </div>
              <div>
                @if ($area['description'] !== '')
                  <p class="osf-t-sm mt-3 whitespace-pre-line text-paper-soft">{{ $area['description'] }}</p>
                @endif
              </div>
              <div>
                @if ($area['points'])
                  <ul class="osf-t-sm mt-4 space-y-2 border-t border-night-line pt-4">
                    @foreach ($area['points'] as $point)
                      <li class="flex gap-2">
                        <svg class="mt-1 size-3 shrink-0 {{ $service['color'] }}" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                          <path d="M6 8l11 12L6 32" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                          <path d="M20 8l11 12-11 12" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>{{ $point }}</span>
                      </li>
                    @endforeach
                  </ul>
                @endif
              </div>
            </li>
          @endforeach
        </ul>
      @elseif ($editor)
        <p class="osf-t-sm mt-6 text-paper-muted" {{ $edit('cooperation') }}>Uzupełnij opisy usług w panelu.</p>
      @endif
      @if ($cooperation['note'] !== '')
        <p class="osf-t-xs mt-6 max-w-4xl whitespace-pre-line text-paper-muted" {{ $edit('cooperation_note') }}>{{ $cooperation['note'] }}</p>
      @endif
    </div>
  </div>
</div>
