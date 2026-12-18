@props(['peserta', 'tagTerpilih' => []])

@php
    $pilihan = $peserta->map(fn ($pengguna) => ['id' => (string) $pengguna->id, 'name' => $pengguna->name])->values();
    $terpilih = collect(old('tag_user_ids', old('tag_dikirim') ? [] : $tagTerpilih))
        ->filter(fn ($id) => is_int($id) || is_string($id))
        ->map(fn ($id) => (string) $id)
        ->intersect($pilihan->pluck('id'))->values()->all();
@endphp

<input type="hidden" name="tag_dikirim" value="1">

@if ($pilihan->isNotEmpty())
    <div x-data="tagRespons({{ Js::from($pilihan) }}, {{ Js::from($terpilih) }})"
        x-on:tag-respons.window="pilih($event.detail.id); $el.closest('form').querySelector('textarea').focus()"
        class="mt-3 space-y-2">
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" x-on:click="buka = !buka; if (buka) $nextTick(() => $refs.cariTag.focus())"
                x-bind:aria-expanded="buka" aria-controls="pilihan-tag" class="inline-flex min-h-9 items-center gap-1 rounded-md border border-[#d7ddd5] px-3 py-1.5 text-sm font-semibold text-emerald-900 hover:bg-emerald-50">
                <span aria-hidden="true">@</span> Tag pengguna
            </button>
            <template x-for="pengguna in tagDipilih" x-bind:key="pengguna.id">
                <button type="button" x-on:click="hapus(pengguna.id)" x-bind:aria-label="'Hapus tag ' + pengguna.name"
                    class="inline-flex max-w-full items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-sm font-medium text-emerald-900 hover:bg-emerald-100">
                    <span class="break-all" x-text="'@' + pengguna.name"></span><span aria-hidden="true">&times;</span>
                </button>
            </template>
        </div>

        <div id="pilihan-tag" x-show="buka" x-cloak class="max-w-lg rounded-md border border-[#d7ddd5] bg-[#f8faf5] p-3">
            <label for="cari-tag" class="sr-only">Cari pengguna untuk ditag</label>
            <input type="search" id="cari-tag" x-ref="cariTag" x-model="cari" placeholder="Cari nama pengguna" class="w-full rounded border-stone-300 bg-white px-3 py-2 text-sm focus:border-emerald-700 focus:ring-emerald-700">
            <div class="mt-2 max-h-48 space-y-1 overflow-y-auto">
                @foreach ($pilihan as $pengguna)
                    <label x-show="cocok({{ Js::from($pengguna['name']) }})" class="flex cursor-pointer items-center gap-2 rounded px-2 py-2 text-sm hover:bg-emerald-50">
                        <input type="checkbox" name="tag_user_ids[]" value="{{ $pengguna['id'] }}" x-model="terpilih" @checked(in_array($pengguna['id'], $terpilih, true))
                            class="rounded border-stone-300 text-emerald-800 focus:ring-emerald-700">
                        <span>{{ '@'.$pengguna['name'] }}</span>
                    </label>
                @endforeach
                <p x-show="!peserta.some(pengguna => cocok(pengguna.name))" class="px-2 py-2 text-sm text-stone-600">Pengguna tidak ditemukan.</p>
            </div>
        </div>
    </div>
@endif

<x-input-error :messages="array_merge($errors->get('tag_user_ids'), ...array_values($errors->get('tag_user_ids.*')))" class="mt-1" />
