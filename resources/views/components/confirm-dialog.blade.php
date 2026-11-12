<div x-data="{
    open: false,
    judul: '',
    pesan: '',
    label: 'Lanjutkan',
    bahaya: false,
    ketik: '',
    isi: '',
    form: null,
    pemicu: null,
    get perluKetik() { return this.ketik !== ''; },
    get siap() { return !this.perluKetik || this.isi === this.ketik; },
    tangani(e) {
        const f = e.target;
        if (!(f instanceof HTMLFormElement) || !f.hasAttribute('data-confirm')) { return; }
        e.preventDefault();
        this.form = f;
        this.pemicu = document.activeElement;
        this.judul = f.dataset.confirmTitle || 'Konfirmasi';
        let pesan = f.dataset.confirmMessage || '';
        const kolom = f.dataset.confirmField ? f.elements[f.dataset.confirmField] : null;
        if (kolom) {
            const nilai = kolom.selectedOptions ? (kolom.selectedOptions[0] ? kolom.selectedOptions[0].text.trim() : '') : kolom.value;
            pesan = pesan.split('{nilai}').join(nilai);
        }
        this.pesan = pesan;
        this.label = f.dataset.confirmLabel || 'Lanjutkan';
        this.bahaya = f.dataset.confirmDanger === '1';
        this.ketik = f.dataset.confirmType || '';
        this.isi = '';
        this.open = true;
        this.$nextTick(() => (this.perluKetik ? this.$refs.ketik : this.$refs.batal).focus());
    },
    setuju() {
        if (!this.siap) { return; }
        const f = this.form;
        if (this.perluKetik && f.elements['konfirmasi']) { f.elements['konfirmasi'].value = this.isi; }
        this.open = false;
        HTMLFormElement.prototype.submit.call(f);
    },
    tutup() {
        if (!this.open) { return; }
        this.open = false;
        this.$nextTick(() => this.pemicu && this.pemicu.focus());
    },
    jebak(e) {
        const el = [...this.$refs.dialog.querySelectorAll('button:not([disabled]), input:not([disabled])')].filter(x => x.offsetParent !== null);
        if (!el.length) { return; }
        const awal = el[0];
        const akhir = el[el.length - 1];
        if (e.shiftKey && document.activeElement === awal) {
            e.preventDefault();
            akhir.focus();
        } else if (!e.shiftKey && document.activeElement === akhir) {
            e.preventDefault();
            awal.focus();
        }
    }
}" @submit.window="tangani($event)" @keydown.escape.window="tutup()">

    <div x-show="open" x-cloak @click.self="tutup()"
        class="fixed inset-0 z-[70] flex items-end justify-center bg-ink/50 p-4 sm:items-center">
        <div x-ref="dialog" role="dialog" aria-modal="true" aria-labelledby="dialog-judul" aria-describedby="dialog-pesan"
            @keydown.tab="jebak($event)" class="w-full max-w-md rounded-2xl border border-line bg-white p-6 shadow-2xl">

            <h2 id="dialog-judul" class="text-lg font-bold text-ink" x-text="judul"></h2>
            <p id="dialog-pesan" class="mt-2 text-sm text-ink-soft" x-text="pesan"></p>

            <div x-show="perluKetik" x-cloak class="mt-4">
                <label for="dialog-ketik" class="block text-sm font-medium text-ink">
                    Ketik <span class="font-mono font-semibold" x-text="ketik"></span> untuk melanjutkan
                </label>
                <input id="dialog-ketik" x-ref="ketik" x-model="isi" type="text" autocomplete="off"
                    autocapitalize="off" spellcheck="false" @keydown.enter.prevent="setuju()"
                    class="mt-1.5 block w-full rounded-xl border-primary-500 bg-white px-3.5 py-2.5 text-sm text-ink focus:border-primary-700 focus:ring-1 focus:ring-primary-700">
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-2">
                <x-btn x-ref="batal" variant="secondary" @click="tutup()">Batal</x-btn>
                <x-btn x-show="! bahaya" @click="setuju()" ::disabled="!siap"><span x-text="label"></span></x-btn>
                <x-btn x-show="bahaya" x-cloak variant="danger" @click="setuju()" ::disabled="!siap"><span
                        x-text="label"></span></x-btn>
            </div>
        </div>
    </div>
</div>
