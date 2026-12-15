@extends('layouts.layout')

@section('title', 'Detail Lost & Found')
@section('active', 'lost-found')

@section('content')
<main class="mx-auto max-w-[1100px] px-4 py-8 sm:px-8 sm:py-10" x-data="forumDetail()">
    <nav class="text-sm font-medium"><a class="text-emerald-900 hover:underline" href="{{ url('/lost-found') }}">Lost &amp; Found</a> / Detail Lost &amp; Found</nav>
    <h1 class="mb-6 mt-2 text-3xl font-bold">Detail Lost &amp; Found</h1>
    <p x-cloak x-show="!item">Postingan tidak ditemukan. <a class="underline" href="{{ url('/lost-found') }}">Kembali ke forum</a></p>
    <template x-if="item">
        <article class="rounded-lg border bg-white p-4 [overflow-wrap:anywhere] sm:p-8">
            <div class="border-b pb-5">
                <p class="font-mono text-sm" x-text="'#LF-' + item.id + ' · ' + item.type + ' ' + item.date"></p>
                <h2 class="my-1 text-xl font-bold sm:text-2xl" x-text="item.name"></h2>
                <p class="text-sm text-stone-600" x-text="item.place + ' • Diposting oleh ' + item.author"></p>
            </div>
            <div class="my-5 grid min-h-[200px] place-items-center rounded-md border text-sm text-stone-600">
                <span x-show="!item.photo">Pratinjau foto belum tersedia</span>
                <template x-if="item.photo"><img class="max-h-96 object-contain" :src="item.photo" :alt="item.name"></template>
            </div>
            <h3 class="mb-1 text-sm font-medium">Informasi Barang</h3>
            <p class="whitespace-pre-wrap" x-text="item.description"></p>
            <section id="respons" class="mt-5 border-t pt-4">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-lg font-semibold">Respons &amp; Informasi</h3>
                    <span class="font-mono text-sm" aria-live="polite" x-text="item.replies.length + ' balasan'"></span>
                </div>
                <template x-for="(reply, index) in item.replies" :key="index">
                    <div class="mb-3 rounded-md border bg-[#f2f4ef] p-3 text-sm">
                        <div class="flex flex-wrap justify-between gap-1">
                            <strong class="font-semibold" :class="reply.author.includes('(Pembuat)') && 'text-emerald-900'" x-text="reply.author"></strong>
                            <span class="text-stone-600" x-text="reply.time"></span>
                        </div>
                        <p class="mt-1 whitespace-pre-wrap" x-text="reply.text"></p>
                    </div>
                </template>
                <p x-show="!item.replies.length" class="text-sm text-stone-600">Belum ada respons.</p>
                <form class="mt-5" x-on:submit.prevent="send()">
                    <label class="text-sm font-medium" for="reply">Berikan Informasi / Respons</label>
                    <textarea id="reply" required maxlength="1000" x-model="message" class="mt-1 block w-full rounded border p-3" rows="2" placeholder="Tulis lokasi terakhir terlihat atau info pengambilan barang..."></textarea>
                    <button class="ml-auto mt-3 block min-h-[44px] w-full rounded-md bg-[#00452f] px-6 py-2 font-medium text-white hover:bg-emerald-900 sm:w-60">Kirim Respons</button>
                </form>
            </section>
        </article>
    </template>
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

function forumDetail() {
    const id = new URLSearchParams(location.search).get('id') || '104';
    return {
        item: forumItems().find(i => i.id === id), message: '',
        send() {
            if (!this.message.trim()) return;
            const items = forumItems();
            const post = items.find(i => i.id === id);
            if (!post) { this.item = null; return; }
            post.replies.push({
                author: post.mine ? post.author + ' (Pembuat)' : 'Farah Azzahra',
                text: this.message.trim(),
                time: new Date().toLocaleString('id-ID', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' })
            });
            if (saveForum(items)) { this.item = post; this.message = ''; }
        }
    };
}
</script>
@endsection
