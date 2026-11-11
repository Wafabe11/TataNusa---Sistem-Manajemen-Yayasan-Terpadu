@php $tahunAjaran = $tahunAjaran ?? null; @endphp

<div class="space-y-5">
    <x-field name="nama" label="Nama tahun ajaran">
        <x-input name="nama" :value="$tahunAjaran?->nama" required maxlength="100" placeholder="contoh: 2026/2027 Ganjil" />
    </x-field>

    <div class="grid gap-5 sm:grid-cols-2">
        <x-field name="tanggal_mulai" label="Tanggal mulai">
            <x-input name="tanggal_mulai" type="date" :value="$tahunAjaran?->tanggal_mulai?->format('Y-m-d')" required />
        </x-field>

        <x-field name="tanggal_selesai" label="Tanggal selesai">
            <x-input name="tanggal_selesai" type="date" :value="$tahunAjaran?->tanggal_selesai?->format('Y-m-d')" required />
        </x-field>
    </div>
</div>
