@extends('layouts.layout')

@section('title', 'Buat Postingan')
@section('active', 'lost-found')

@section('content')
<main class="mx-auto max-w-[964px] px-4 py-8 sm:px-8 sm:py-10">
    <nav class="text-sm font-medium"><a href="{{ route('lostFound') }}" class="font-semibold text-emerald-900 hover:underline">Lost &amp; Found</a> / Buat Postingan</nav>
    <h1 class="mb-2 mt-3 text-3xl font-bold">Buat Postingan</h1>
    <p class="text-stone-600">Isi informasi barang yang hilang agar warga kampus bisa membantu menemukannya.</p>
    <form class="mt-6 space-y-5 rounded-lg border bg-white p-4 sm:p-8" x-data="newPost()" x-on:submit.prevent="publish()">
        <h2 class="border-b pb-3 text-xl font-bold">Informasi barang</h2>
        <label class="block font-medium">Nama
            <input required maxlength="120" pattern=".*\S.*" x-model="name" placeholder="Contoh: Tumbler hijau 750 ml" class="mt-2 block w-full rounded border p-3 font-normal">
        </label>
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="min-w-0 font-medium">Lokasi Terakhir
                <select required x-model="place" class="mt-2 block h-[50px] w-full rounded border bg-white px-3 font-normal">
                    <option value="" disabled>Pilih lokasi terakhir</option>
                    <option>Perpustakaan Pusat Lt. 2</option>
                    <option>Parkiran Gedung C</option>
                    <option>Kantin Pusat</option>
                    <option>Gedung A</option>
                    <option>Gedung Teknik Sipil (Blok B)</option>
                    <option>Lainnya</option>
                </select>
            </label>
            <label class="min-w-0 font-medium">Tanggal Kehilangan
                <input required type="date" :max="today" x-model="date" class="mt-2 block h-[50px] w-full min-w-0 rounded border bg-white px-3 font-normal">
            </label>
        </div>
        <label class="block font-medium">Deskripsi
            <textarea required maxlength="2000" x-model="description" class="mt-2 block w-full rounded border p-3 font-normal" rows="5" placeholder="Jelaskan ciri-ciri barang dan kapan terakhir kali Anda melihatnya."></textarea>
        </label>
        <fieldset class="min-w-0">
            <legend class="mb-2 font-medium">Foto</legend>
            <div class="flex flex-wrap items-center gap-3 rounded-md border border-dashed border-stone-300 bg-[#f2f4ef] p-4">
                <svg x-show="!photo" aria-hidden="true" class="h-11 w-11 rounded-md border bg-white p-3 text-emerald-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m4 19 6-6 3 3 4-5 4 5"/>
                </svg>
                <template x-if="photo"><img :src="photo" alt="Pratinjau foto barang" class="h-20 w-20 rounded object-cover"></template>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold">Unggah foto barang</p>
                    <p class="text-xs text-stone-600">Gunakan foto yang memperlihatkan ciri khas barang. Format JPG atau PNG, maksimal 2 MB.</p>
                </div>
                <input x-ref="file" type="file" accept="image/jpeg,image/png" class="hidden" x-on:change="preview($event.target)">
                <button type="button" x-on:click="$refs.file.click()" class="min-h-[44px] w-full rounded-md border bg-white px-5 font-medium text-emerald-900 sm:w-auto" x-text="photo ? 'Ganti Foto' : 'Pilih Foto'"></button>
                <button type="button" x-cloak x-show="photo" x-on:click="photo = ''; $refs.file.value = ''" class="text-sm text-red-700">Hapus foto</button>
            </div>
        </fieldset>
        <p role="alert" x-cloak x-show="error" x-text="error" class="text-sm text-red-700"></p>
        <div class="flex flex-wrap justify-end gap-2 border-t pt-4">
            <a class="rounded-md border px-4 py-3 font-medium text-emerald-900" href="{{ url('/lost-found') }}">Batal</a>
            <button :disabled="loading" class="rounded-md bg-[#00452f] px-4 py-3 font-medium text-white hover:bg-emerald-900 disabled:opacity-50">Terbitkan Postingan</button>
        </div>
    </form>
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

function newPost() {
    const now = new Date();
    return {
        today: new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10),
        name: '', place: '', date: '', description: '', photo: '', loading: false, error: '',
        preview(input) {
            const file = input.files[0];
            if (!file) return;
            this.photo = ''; this.error = '';
            if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 2097152) {
                this.error = 'Pilih foto JPG atau PNG berukuran maksimal 2 MB.';
                input.value = '';
                return;
            }
            this.loading = true;
            const reader = new FileReader();
            reader.onload = () => { this.photo = reader.result; };
            reader.onerror = () => { this.error = 'Foto tidak dapat dibaca.'; };
            reader.onloadend = () => { this.loading = false; };
            reader.readAsDataURL(file);
        },
        publish() {
            if (this.loading) return;
            if (!this.name.trim() || !this.description.trim()) {
                this.error = 'Lengkapi nama dan deskripsi barang.';
                return;
            }
            const post = {
                id: String(Date.now()), name: this.name.trim(), place: this.place, photo: this.photo,
                date: new Date(this.date + 'T00:00:00').toLocaleDateString('id-ID', { dateStyle: 'medium' }),
                author: 'Farah Azzahra', type: 'Hilang', mine: true, days: 14, age: 'Baru saja',
                description: this.description.trim(), replies: []
            };
            if (saveForum([post, ...forumItems()])) location.assign("{{ url('/lost-found') }}");
        }
    };
}
</script>
@endsection
