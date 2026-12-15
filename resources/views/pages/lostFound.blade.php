@extends('layouts.layout')

@section('title', 'Lost & Found')
@section('active', 'lost-found')

@section('content')
<main class="mx-auto max-w-[1440px] px-4 py-7 sm:px-7 sm:py-10" x-data="forumList()" x-on:pageshow.window="items = forumItems()">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight sm:text-[30px] sm:leading-10">Forum Barang Hilang &amp; Temuan Kampus</h1>
            <p class="mt-1 max-w-[710px] text-sm text-stone-600 sm:text-base">Bantu civitas kampus menemukan kembali barang yang hilang atau melaporkan temuan. Setiap postingan otomatis terhapus setelah 14 hari sejak dibuat.</p>
        </div>
        <a href="{{ route('buatPostingan') }}" class="flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-[#00452f] px-5 py-3 font-medium text-white hover:bg-emerald-900">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
            Buat Postingan Lost &amp; Found
        </a>
    </div>

    <section aria-label="Filter postingan" class="my-6 grid gap-3 rounded-lg border bg-white p-4 sm:grid-cols-2 lg:grid-cols-4 lg:p-5" x-on:input="page = 1">
        <label class="text-sm font-medium sm:col-span-2">Cari Barang atau Lokasi
            <span class="relative mt-1 block">
                <svg class="absolute left-3 top-3 h-5 w-5 text-stone-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="6"/><path d="m15 15 6 6"/></svg>
                <input type="search" x-model="query" placeholder="Cari tumbler, KTM, kunci motor, perpustakaan..." class="h-11 w-full rounded border bg-[#f2f4ef] pl-10 pr-3 text-base font-normal">
            </span>
        </label>
        <label class="text-sm font-medium">Jenis Postingan
            <select x-model="type" class="mt-1 block h-11 w-full rounded border bg-[#f2f4ef] px-3 text-base font-normal">
                <option value="">Semua (Hilang &amp; Temuan)</option><option>Hilang</option><option>Temuan</option>
            </select>
        </label>
        <label class="text-sm font-medium">Kepemilikan
            <select x-model="owner" class="mt-1 block h-11 w-full rounded border bg-[#f2f4ef] px-3 text-base font-normal">
                <option value="">Semua Postingan</option><option value="me">Postingan Saya</option><option value="other">Postingan Orang Lain</option>
            </select>
        </label>
    </section>

    <div class="space-y-3">
        <template x-for="item in visible" :key="item.id">
            <article class="rounded-lg border border-[#d7ddd5] bg-white p-4 [overflow-wrap:anywhere] sm:p-7">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-stone-600"><span :class="item.mine && 'font-semibold text-emerald-900'" x-text="(item.mine ? 'Postingan Anda • ' : '') + item.author"></span> · <span x-text="item.age"></span></p>
                        <h2 class="my-1 text-lg font-bold sm:text-xl"><a class="hover:underline" :href="'{{ url('/lost-found/detail') }}?id=' + item.id" x-text="item.name"></a></h2>
                        <p class="text-sm text-stone-600" x-text="[item.place, item.spot, item.date].filter(Boolean).join(' • ')"></p>
                    </div>
                    <span class="shrink-0 rounded px-2 py-1 text-xs font-semibold sm:text-sm" :class="item.type === 'Hilang' ? 'bg-orange-50 text-amber-900' : 'bg-emerald-100 text-emerald-900'" x-text="'● ' + item.type"></span>
                </div>
                <p class="my-3 text-stone-700" x-text="item.description"></p>
                <footer class="flex flex-wrap items-center gap-3 border-t pt-3 text-sm">
                    <span class="font-mono" :class="item.days <= 2 && 'text-red-700'" x-text="'Terhapus otomatis: ' + item.days + ' hari lagi'"></span>
                    <a x-show="item.replies.length" :href="'{{ url('/lost-found/detail') }}?id=' + item.id + '#respons'" class="flex items-center gap-1 text-emerald-900 hover:underline" :class="!item.mine && 'ml-auto'">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 4h18v14H8l-5 3z"/></svg>
                        <span x-text="item.replies.length + ' respons'"></span>
                    </a>
                    <div x-show="item.mine" class="ml-auto flex flex-wrap gap-2">
                        <button x-on:click="bump(item)" :disabled="!!item.wait" class="rounded border bg-[#f2f4ef] px-3 py-2 text-emerald-900 disabled:text-stone-600" x-text="item.wait ? '↑ Bump (' + item.wait + ' jam lagi)' : '↑ Bump ke Atas'"></button>
                        <button x-on:click="remove(item)" class="rounded border px-3 py-2 text-red-700 hover:bg-red-50">Hapus</button>
                    </div>
                </footer>
            </article>
        </template>
        <p x-cloak x-show="!visible.length" class="rounded-lg border bg-white p-8 text-center">Tidak ada postingan yang sesuai.</p>
    </div>
    <footer class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t pt-4 text-sm">
        <span aria-live="polite" x-text="visible.length + ' postingan ditampilkan'"></span>
        <nav aria-label="Halaman forum" class="flex flex-wrap gap-2 text-emerald-900">
            <button class="rounded-md border bg-white px-2 py-3 disabled:opacity-50" :disabled="page === 1" x-on:click="page--">‹ Sebelumnya</button>
            <template x-for="n in pages" :key="n">
                <button class="min-w-[40px] rounded-md border" x-on:click="page = n" :class="n === page ? 'bg-[#00452f] text-white' : 'bg-white'" x-text="n"></button>
            </template>
            <button class="rounded-md border bg-white px-2 py-3 disabled:opacity-50" :disabled="page >= pages" x-on:click="page++">Berikutnya ›</button>
        </nav>
    </footer>
</main>
<script>
function forumItems() {
    const defaults = [
        {
            id: '104', name: 'Tumbler Hijau Botol Stainless 750ml', type: 'Hilang',
            author: 'Rafi Pratama', mine: true, age: 'Di-bump 2 jam lalu', wait: 10, days: 12,
            place: 'Perpustakaan Pusat Lt. 2', spot: 'Meja Baca Timur', date: '5 Des 2026, 16:30',
            description: 'Tertinggal di meja baca dekat jendela timur setelah mengerjakan tugas. Terdapat stiker kecil himpunan di bagian bawah botol.',
            replies: [
                { author: 'Dimas Wijaya (Arsitektur)', time: '6 Des, 08:15', text: 'Tadi pagi saya lihat petugas perpustakaan mengamankan tumbler hijau ke meja resepsionis lantai 1.' },
                { author: 'Rafi Pratama (Pembuat)', time: '6 Des, 09:02', text: 'Terima kasih infonya Mas Dimas! Siang ini saya cek ke resepsionis lantai 1.' }
            ]
        },
        {
            id: '103', name: 'Kunci Motor Honda + Gantungan Kulit Cokelat', type: 'Temuan',
            author: 'Nadia Putri (Psikologi)', mine: false, age: '4 jam lalu', days: 13,
            place: 'Parkiran Gedung C', spot: 'Dekat Pos Satpam', date: '6 Des 2026, 11:15',
            description: 'Ditemukan masih tergantung di jok motor area parkir barat Gedung C. Saat ini sudah dititipkan di Pos Satpam Utama.',
            replies: [{ author: 'Arif (Teknik Sipil)', time: '6 Des, 12:10', text: 'Terima kasih, saya akan mengecek ke pos satpam.' }]
        },
        {
            id: '102', name: 'Kartu Tanda Mahasiswa (KTM) a.n. Rafi Pratama', type: 'Hilang',
            author: 'Rafi Pratama', mine: true, age: '12 hari lalu', days: 2,
            place: 'Kantin Pusat', spot: 'Koridor Gedung A', date: '24 Nov 2026, 13:00',
            description: 'Terjatuh dari saku jaket saat makan siang di area kantin pusat. Mohon info jika ada yang menemukan.', replies: []
        },
        {
            id: '101', name: 'Payung Lipat Biru', type: 'Temuan',
            author: 'Alya (RPL)', mine: false, age: '13 hari lalu', days: 1,
            place: 'Gedung A', spot: 'Lobi', date: '23 Nov 2026, 10:15',
            description: 'Payung biru ditemukan di bangku lobi. Silakan hubungi petugas lobi untuk mengambilnya.', replies: []
        }
    ];
    try {
        const saved = JSON.parse(sessionStorage.getItem('kampuscare.forum.v1'));
        if (Array.isArray(saved)) return saved;
    } catch {}
    return defaults;
}

function saveForum(items) {
    try {
        sessionStorage.setItem('kampuscare.forum.v1', JSON.stringify(items));
        return true;
    } catch {
        alert('Penyimpanan tab tidak tersedia atau penuh. Coba gunakan foto yang lebih kecil.');
        return false;
    }
}

function forumList() {
    return {
        items: forumItems(), query: '', type: '', owner: '', page: 1,
        get matches() {
            const key = this.query.trim().toLowerCase();
            return this.items.filter(i =>
                (!this.type || this.type === i.type) &&
                (!this.owner || i.mine === (this.owner === 'me')) &&
                [i.name, i.place, i.spot].join(' ').toLowerCase().includes(key)
            );
        },
        get pages() { return Math.ceil(this.matches.length / 3); },
        get visible() { return this.matches.slice(3 * (this.page - 1), 3 * this.page); },
        bump(item) {
            if (item.wait) return;
            const next = [{ ...item, age: 'Baru di-bump', wait: 12 }, ...this.items.filter(i => i.id !== item.id)];
            if (saveForum(next)) { this.items = next; this.page = 1; }
        },
        remove(item) {
            if (!confirm('Hapus postingan ini dari tab ini?')) return;
            const next = this.items.filter(i => i.id !== item.id);
            if (saveForum(next)) {
                this.items = next;
                this.page = Math.max(1, Math.min(this.page, this.pages));
            }
        }
    };
}
</script>
@endsection
