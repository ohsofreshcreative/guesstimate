{{-- Okno wyboru grafiki z biblioteki mediów dla komponentu Alpine mediaPick (media-pick.js). $dialogId, $title. --}}
<div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto px-4 py-10" x-show="open" x-cloak role="dialog" aria-modal="true" aria-labelledby="{{ $dialogId }}-title" x-on:keydown.escape.window="open = false">
  <div class="fixed inset-0 bg-ink/50" x-on:click="open = false"></div>
  <div class="relative w-full max-w-4xl rounded-panel bg-surface shadow-overlay">
    <div class="flex flex-wrap items-center gap-3 border-b border-line px-5 py-3">
      <h2 id="{{ $dialogId }}-title" class="text-lg font-semibold">{{ $title }}</h2>
      <div class="ml-auto flex gap-2">
        <label for="{{ $dialogId }}-q" class="sr-only">Szukaj w bibliotece</label>
        <input type="search" id="{{ $dialogId }}-q" x-model="q" x-on:keydown.enter.prevent="load(true)" placeholder="Szukaj…" class="block w-52 rounded-control border border-line-strong bg-surface px-3 py-2 text-ink placeholder:text-ink-muted focus:border-accent focus:ring-accent">
        <x-gst.button variant="secondary" x-on:click="load(true)">Szukaj</x-gst.button>
      </div>
      <x-gst.button variant="ghost" x-on:click="open = false">Zamknij</x-gst.button>
    </div>
    <div class="max-h-140 overflow-y-auto p-5">
      <p class="mb-3 text-sm text-danger" x-show="error" x-text="error"></p>
      <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-5">
        <template x-for="item in items" :key="item.id">
          <button type="button" class="text-left" x-on:click="pick(item)">
            <span class="block aspect-square overflow-hidden rounded-control border-2 bg-canvas" :class="id === item.id ? 'border-accent' : 'border-transparent hover:border-line-strong'">
              <img :src="item.thumb" alt="" loading="lazy" class="size-full object-cover">
            </span>
            <span class="mt-1 block truncate text-xs" x-text="item.name"></span>
          </button>
        </template>
      </div>
      <p class="py-6 text-center text-sm text-ink-muted" x-show="! loading && ! items.length">Brak obrazów w bibliotece.</p>
      <p class="py-3 text-center text-sm text-ink-muted" x-show="loading">Wczytywanie…</p>
      <div class="mt-4 text-center" x-show="more && ! loading"><x-gst.button variant="secondary" x-on:click="load()">Pokaż więcej</x-gst.button></div>
    </div>
  </div>
</div>
