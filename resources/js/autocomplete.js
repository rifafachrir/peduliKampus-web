function pasangAutocomplete(select, index) {
    const wajib = select.required;
    const wadah = document.createElement('div');
    const input = document.createElement('input');
    const daftar = document.createElement('ul');
    const label = select.labels[0] ?? select.parentElement.querySelector('label')
        ?? select.parentElement.previousElementSibling;
    let pilihan = [];
    let aktif = -1;

    wadah.className = 'pilihan-autocomplete';
    daftar.id = 'pilihan-' + index;
    daftar.hidden = true;
    daftar.setAttribute('role', 'listbox');
    input.id = 'pencarian-' + index;
    input.autocomplete = 'off';
    input.setAttribute('role', 'combobox');
    input.setAttribute('aria-autocomplete', 'list');
    input.setAttribute('aria-controls', daftar.id);
    input.setAttribute('aria-label', label?.textContent.trim() || select.name);
    input.setAttribute('aria-expanded', 'false');
    wadah.append(input, daftar);

    function tutup() {
        daftar.hidden = true;
        input.setAttribute('aria-expanded', 'false');
        input.removeAttribute('aria-activedescendant');
        aktif = -1;
    }

    function sinkronkan() {
        tutup();
        input.value = select.value ? select.selectedOptions[0].text : '';
        input.setCustomValidity('');
    }

    function perbarui() {
        const opsi = Array.from(select.options).filter(item => !item.disabled);
        const panjang = opsi.filter(item => item.value).length > 10;
        select.required = wajib && !panjang;
        select.classList.toggle('pilihan-asli', panjang);
        if (!panjang) {
            wadah.remove();
            if (label?.htmlFor === input.id) {
                label.htmlFor = select.id;
            }
            return;
        }

        select.after(wadah);
        if (select.id && label?.htmlFor === select.id) {
            label.htmlFor = input.id;
        }
        input.className = select.className;
        input.classList.remove('pilihan-asli');
        input.disabled = select.disabled;
        input.required = wajib;
        input.placeholder = select.querySelector('option[value=""]')?.text || 'Cari pilihan';
        sinkronkan();
    }

    function tandai(index) {
        if (!pilihan.length) return;
        daftar.children[aktif]?.setAttribute('aria-selected', 'false');
        aktif = (index + pilihan.length) % pilihan.length;
        const item = daftar.children[aktif];
        item.setAttribute('aria-selected', 'true');
        input.setAttribute('aria-activedescendant', item.id);
        item.scrollIntoView({ block: 'nearest' });
    }

    function tampilkan(teks = '') {
        const kata = teks.trim().toLowerCase();
        pilihan = Array.from(select.options).filter(item => !item.disabled && item.text.toLowerCase().includes(kata));
        daftar.replaceChildren();
        aktif = -1;
        input.removeAttribute('aria-activedescendant');
        pilihan.forEach((opsi, i) => {
            const item = document.createElement('li');
            item.id = daftar.id + '-' + i;
            item.textContent = opsi.text;
            item.setAttribute('role', 'option');
            item.addEventListener('click', () => pilih(opsi));
            daftar.append(item);
        });
        if (!pilihan.length) {
            const kosong = document.createElement('li');
            kosong.textContent = 'Pilihan tidak ditemukan';
            daftar.append(kosong);
        }
        daftar.hidden = false;
        input.setAttribute('aria-expanded', 'true');
        const posisi = pilihan.findIndex(item => kata ? item.text.toLowerCase() === kata : item.selected);
        if (posisi >= 0 || kata) tandai(Math.max(0, posisi));
    }

    function pilih(opsi) {
        const berubah = !opsi.selected;
        opsi.selected = true;
        sinkronkan();
        if (berubah) select.dispatchEvent(new Event('change', { bubbles: true }));
    }

    input.addEventListener('focus', () => {
        input.select();
        tampilkan();
    });
    input.addEventListener('click', () => {
        if (daftar.hidden) {
            input.select();
            tampilkan();
        }
    });
    input.addEventListener('input', () => {
        input.setCustomValidity('Pilih salah satu opsi dari daftar.');
        tampilkan(input.value);
    });
    input.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            sinkronkan();
        } else if (['ArrowDown', 'ArrowUp'].includes(event.key)) {
            event.preventDefault();
            if (daftar.hidden) tampilkan();
            tandai(event.key === 'ArrowDown' ? aktif + 1 : (aktif < 0 ? -1 : aktif - 1));
        } else if (event.key === 'Enter' && !daftar.hidden) {
            event.preventDefault();
            if (aktif >= 0) pilih(pilihan[aktif]);
        }
    });
    daftar.addEventListener('mousedown', event => event.preventDefault());
    input.addEventListener('blur', () => {
        const cocok = pilihan.find(item => item.text.toLowerCase() === input.value.trim().toLowerCase()
            || (!input.value && !item.value));
        if (cocok && !daftar.hidden) pilih(cocok);
        else sinkronkan();
    });
    select.addEventListener('change', sinkronkan);
    select.form?.addEventListener('reset', () => setTimeout(sinkronkan));
    new MutationObserver(perbarui).observe(select, { childList: true, attributes: true, attributeFilter: ['disabled'] });
    perbarui();
}

document.querySelectorAll('select:not([multiple])').forEach(pasangAutocomplete);
