

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('popupNotifikasi', () => ({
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

Alpine.start();
