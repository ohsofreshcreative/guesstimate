{{-- Wzór strony „Perspektywa dalszej współpracy”: wstęp, zdanie pod usługami i opisy z punktami dwóch usług dla branż.
     Nowa oferta projektu dostaje kopię pierwszej branży; w edytorze dokumentu wybór branży podmienia opisy i punkty usług.
     Stan w Alpine, zapis zwykłym formularzem: cały wzór jako JSON w polu „payload”. --}}
@php
  use App\Guesstimate\Document\Cooperation;
  $btn = 'inline-flex items-center justify-center gap-2 rounded-control px-3 py-1.5 text-sm font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50';
  $secondary = $btn . ' border border-line-strong bg-surface text-ink hover:bg-canvas';
  $input = 'block w-full rounded-control border-line-strong px-3 py-1.5 text-sm focus:border-accent focus:ring-accent';
  $label = 'mb-1 block text-sm font-medium';
  $sent = isset($old['payload']) ? json_decode((string) $old['payload'], true) : null;
  $template = is_array($sent) ? $sent : Cooperation::template($settings);
  $blank = ['name' => '', 'areas' => array_fill_keys(array_keys(Cooperation::AREAS), ['description' => '', 'points' => ''])];
@endphp
<form method="post" action="{{ route('gst.settings.update', ['section' => 'perspektywa']) }}" class="max-w-6xl space-y-6"
  x-data="{
    template: @js($template),
    add() { if (this.template.industries.length < {{ Cooperation::MAX_INDUSTRIES }}) this.template.industries.push(@js($blank)); },
    remove(index) { if (window.confirm(`Usunąć branżę „${this.template.industries[index].name || index + 1}”?`)) this.template.industries.splice(index, 1); },
    move(index, delta) { const list = this.template.industries; const target = index + delta; if (target >= 0 && target < list.length) list.splice(target, 0, list.splice(index, 1)[0]); },
  }" novalidate>
  <x-gst.csrf />
  <input type="hidden" name="payload" :value="JSON.stringify(template)">

  <section class="rounded-panel border border-line bg-surface p-6 shadow-panel">
    <h2 class="text-lg font-semibold">Perspektywa dalszej współpracy — wzór strony</h2>
    <p class="mt-1 text-ink-soft">Strona oferty projektu z dwiema usługami po wdrożeniu: {{ implode(' i ', Cooperation::AREAS) }}. Nowa oferta dostaje wstęp, zdanie pod usługami oraz opisy i punkty pierwszej branży z listy. W edytorze dokumentu wybierzesz inną branżę i zaznaczysz, którą usługę rekomendujesz. Zmiana wzoru nie zmienia zapisanych ofert.</p>
    @if (! empty($errors['payload']))<p class="mt-2 text-sm text-danger">{{ $errors['payload'] }}</p>@endif

    <div class="mt-6 grid gap-5 lg:grid-cols-2">
      <div class="min-w-0">
        <p class="{{ $label }}">Wstęp</p>
        <div x-data="richText()" x-modelable="html" x-model="template.intro" class="min-w-0">
          @include('guesstimate.partials.rich-text-body', ['label' => 'Wstęp', 'id' => 'f-cooperation-intro', 'headings' => true])
        </div>
        @if (! empty($errors['intro']))<p class="mt-1 text-sm text-danger">{{ $errors['intro'] }}</p>@endif
      </div>
      <div>
        <label class="{{ $label }}" for="f-cooperation-note">Zdanie pod usługami</label>
        <textarea id="f-cooperation-note" rows="3" class="{{ $input }}" x-model="template.note" maxlength="400"></textarea>
      </div>
    </div>
  </section>

  <section class="rounded-panel border border-line bg-surface p-6 shadow-panel">
    <h2 class="text-lg font-semibold">Branże <span class="font-normal text-ink-muted" x-text="`(${template.industries.length}/{{ Cooperation::MAX_INDUSTRIES }})`"></span></h2>
    <p class="mt-1 text-sm text-ink-soft">Opis i punkty każdej usługi (jeden punkt w wierszu). Pierwsza branża jest domyślna w nowej ofercie. Usługa bez opisu i punktów nie pojawi się na stronie.</p>
    @if (! empty($errors['industries']))<p class="mt-2 text-sm text-danger">{{ $errors['industries'] }}</p>@endif

    <div class="mt-4 space-y-4">
      <template x-for="(industry, index) in template.industries" :key="index">
        <div class="rounded-control border border-line p-4">
          <div class="flex items-center gap-2">
            <input type="text" class="{{ $input }} max-w-sm font-medium" x-model="industry.name" maxlength="60" placeholder="Nazwa branży" :aria-label="`Nazwa branży ${index + 1}`">
            <span class="text-xs text-ink-muted" x-show="index === 0">domyślna</span>
            <button type="button" class="ml-auto rounded-control px-1.5 text-ink-muted hover:bg-canvas disabled:opacity-30" x-on:click="move(index, -1)" :disabled="index === 0" aria-label="Przenieś wyżej">↑</button>
            <button type="button" class="rounded-control px-1.5 text-ink-muted hover:bg-canvas disabled:opacity-30" x-on:click="move(index, 1)" :disabled="index === template.industries.length - 1" aria-label="Przenieś niżej">↓</button>
            <button type="button" class="rounded-control px-1.5 text-xs text-danger hover:bg-danger-soft" x-on:click="remove(index)">Usuń</button>
          </div>
          <div class="mt-3 grid gap-3 md:grid-cols-2">
            @foreach (Cooperation::AREAS as $key => $name)
              <div class="space-y-1.5 text-sm">
                <p class="font-medium">{{ $name }}</p>
                <textarea rows="3" class="{{ $input }}" x-model="industry.areas.{{ $key }}.description" maxlength="400" placeholder="Opis" aria-label="Opis: {{ $name }}"></textarea>
                <textarea rows="4" class="{{ $input }}" x-model="industry.areas.{{ $key }}.points" maxlength="600" placeholder="Punkty — jeden w wierszu" aria-label="Punkty: {{ $name }}"></textarea>
              </div>
            @endforeach
          </div>
        </div>
      </template>
    </div>
    @foreach ($errors as $key => $message)
      @if (str_starts_with((string) $key, 'industries.'))<p class="mt-2 text-sm text-danger">{{ $message }}</p>@endif
    @endforeach
    <button type="button" class="{{ $secondary }} mt-4" x-on:click="add()" :disabled="template.industries.length >= {{ Cooperation::MAX_INDUSTRIES }}">+ Dodaj branżę</button>
  </section>

  <x-gst.button type="submit">Zapisz wzór</x-gst.button>
</form>
