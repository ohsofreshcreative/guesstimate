{{-- „Perspektywa dalszej współpracy”: cztery równoległe obszary współpracy (bez chronologii) ze statusem i legendą statusów
     użytych w tabeli. Dane: $doc['cooperation'] (Cooperation::present), wstęp: $page['html']. --}}
@php
  $cooperation = $doc['cooperation'] ?? ['areas' => [], 'statuses' => [], 'note' => ''];
  $labels = array_column($cooperation['statuses'], 'label', 'key');
  $dots = ['scope' => 'bg-green', 'recommended' => 'bg-orange', 'potential' => 'border-2 border-paper-muted'];
@endphp
<div class="osf-pad osf-column">
  <img src="{{ $logo }}" alt="OhSoFresh Creative" class="osf-logo self-start">
  <div class="osf-center">
    @include('guesstimate.public.partials.heading', ['page' => $page, 'edit' => $edit, 'class' => 'mt-5'])
    <div class="max-w-5xl" data-flow-body>
      @if (! empty($page['html']))
        <div class="osf-prose osf-t-sm mt-3 max-w-4xl" {{ $edit('html') }}>{!! $page['html'] !!}</div>
      @endif
      @if ($cooperation['areas'])
        <div class="mt-6" role="table" aria-label="Obszary współpracy" {{ $edit('cooperation') }}>
          <div class="osf-t-xs hidden gap-x-6 border-b border-night-line pb-2 font-bold uppercase tracking-wider text-paper-muted md:grid md:grid-cols-4 sheet:grid sheet:grid-cols-4" role="row">
            <span role="columnheader">Obszar</span>
            <span class="md:col-span-3 sheet:col-span-3" role="columnheader">Możliwości współpracy</span>
          </div>
          @foreach ($cooperation['areas'] as $area)
            <div class="grid gap-x-6 gap-y-1 border-b border-night-line py-3 md:grid-cols-4 sheet:grid-cols-4" role="row">
              <p class="osf-t-base flex items-center gap-3 font-bold" role="cell">
                <span class="size-3 shrink-0 rounded-full {{ $dots[$area['status']] }}" aria-hidden="true"></span>
                <span>{{ $area['name'] }}<span class="sr-only"> ({{ $labels[$area['status']] }})</span></span>
              </p>
              <p class="osf-t-sm whitespace-pre-line text-paper-soft md:col-span-3 sheet:col-span-3" role="cell">{{ $area['text'] }}</p>
            </div>
          @endforeach
        </div>
        <ul class="osf-t-xs mt-4 flex flex-wrap gap-x-6 gap-y-2 text-paper-soft" aria-label="Statusy obszarów">
          @foreach ($cooperation['statuses'] as $status)
            <li class="flex items-center gap-2">
              <span class="size-3 shrink-0 rounded-full {{ $dots[$status['key']] }}" aria-hidden="true"></span>{{ $status['label'] }}
            </li>
          @endforeach
        </ul>
      @elseif ($editor)
        <p class="osf-t-sm mt-6 text-paper-muted" {{ $edit('cooperation') }}>Uzupełnij opisy obszarów w panelu.</p>
      @endif
      @if ($cooperation['note'] !== '')
        <p class="osf-t-xs mt-5 whitespace-pre-line text-paper-muted" {{ $edit('cooperation_note') }}>{{ $cooperation['note'] }}</p>
      @endif
    </div>
  </div>
</div>
