

import Alpine from 'alpinejs';
import './autocomplete';

window.Alpine = Alpine;

Alpine.data('popupNotifikasi', () => ({
    timer: null,
    memuat: false,
    terakhirDiperiksa: Date.now(),

    init() {
        this.aturPolling();
    },

    destroy() {
        clearTimeout(this.timer);
    },

    aturPolling() {
        clearTimeout(this.timer);
        if (document.hidden || !navigator.onLine || this.memuat || !this.$root.isConnected) {
            return;
        }

        const jeda = Math.max(0, 60_000 - (Date.now() - this.terakhirDiperiksa));
        this.timer = setTimeout(() => this.perbarui(), jeda);
    },

    async perbarui() {
        const root = this.$root;
        this.memuat = true;
        this.terakhirDiperiksa = Date.now();
        try {
            const response = await fetch(root.dataset.url, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-Versi-Notifikasi': root.dataset.versi,
                },
            });
            if (response.status === 401) {
                return;
            }
            if (response.status === 200 && !response.redirected) {
                const template = document.createElement('template');
                template.innerHTML = await response.text();
                const baru = template.content.firstElementChild;
                if (baru?.dataset.versi && root.isConnected) {
                    const tombol = baru.querySelector('button');
                    this.$refs.tombolNotifikasi.setAttribute('aria-label', tombol.getAttribute('aria-label'));
                    this.$refs.tombolNotifikasi.replaceChildren(...tombol.childNodes);
                    this.$refs.popupNotifikasi.replaceChildren(...baru.querySelector('dialog').childNodes);
                    root.dataset.versi = baru.dataset.versi;
                    this.$nextTick(() => this.posisikan());
                }
            }
        } catch (error) {
            console.warn('Gagal memperbarui notifikasi', error);
        }
        this.memuat = false;
        this.aturPolling();
    },

    buka() {
        this.$refs.popupNotifikasi.showModal();
        this.posisikan();
    },

    posisikan() {
        const popup = this.$refs.popupNotifikasi;

        if (!popup.open) {
            return;
        }

        const lonceng = this.$refs.tombolNotifikasi.getBoundingClientRect();
        const lebarLayar = document.documentElement.clientWidth;
        const jarakTepi = 16;
        const posisiKiri = Math.min(lonceng.right, lebarLayar - jarakTepi) - popup.offsetWidth;

        popup.style.left = Math.max(jarakTepi, posisiKiri) + 'px';
        popup.style.setProperty('--posisi-atas', (lonceng.bottom + 8) + 'px');
    },
}));

Alpine.data('isiNotifikasi', () => ({
    lengkap: false,
    terpotong: false,
    pengamat: null,

    amatiTeks() {
        const teks = [this.$refs.judul, this.$refs.deskripsi];

        this.pengamat = new ResizeObserver(() => {
            if (!this.lengkap) {
                this.terpotong = teks.some((elemen) => elemen.scrollHeight > elemen.clientHeight);
            }
        });

        teks.forEach((elemen) => this.pengamat.observe(elemen));
    },

    destroy() {
        this.pengamat?.disconnect();
    },
}));

Alpine.data('tagRespons', (peserta, terpilih) => ({
    peserta,
    terpilih,
    buka: false,
    cari: '',

    get tagDipilih() {
        return this.peserta.filter(pengguna => this.terpilih.includes(pengguna.id));
    },

    cocok(nama) {
        return nama.toLocaleLowerCase().includes(this.cari.trim().toLocaleLowerCase());
    },

    pilih(id) {
        const penggunaId = String(id);

        if (this.peserta.some(pengguna => pengguna.id === penggunaId) && !this.terpilih.includes(penggunaId)) {
            this.terpilih.push(penggunaId);
        }
    },

    hapus(id) {
        this.terpilih = this.terpilih.filter(penggunaId => penggunaId !== id);
    },
}));

Alpine.start();
