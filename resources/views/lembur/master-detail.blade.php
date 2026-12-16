@extends('layouts.app')

@section('title', 'Pengajuan Surat Lembur - Master-Detail')
@section('subtitle', 'Input Pengajuan Lembur Multi Pegawai')

@section('content')
    @php
        $oldDetails = old('details');
        if (!is_array($oldDetails) || count($oldDetails) === 0) {
            $oldDetails = [
                ['id_pegawai' => '', 'jam_mulai' => '', 'jam_selesai' => ''],
            ];
        } else {
            $oldDetails = array_values($oldDetails);
        }
    @endphp

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100 bg-slate-50/70">
            <h2 class="text-base font-semibold text-slate-900">Form Pengajuan Lembur (Master-Detail)</h2>
        </div>

        <form id="form-lembur-master-detail" action="{{ route('lembur.master_detail.store') }}" method="POST" class="p-4 sm:p-6 space-y-6">
            @csrf

            <div class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label for="tgl_dibutuhkan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Tanggal Dibutuhkan <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input
                                type="text"
                                name="tgl_dibutuhkan"
                                id="tgl_dibutuhkan"
                                value="{{ old('tgl_dibutuhkan', date('Y-m-d')) }}"
                                placeholder="YYYY-MM-DD"
                                autocomplete="off"
                                required
                                class="w-full rounded-xl border {{ $errors->has('tgl_dibutuhkan') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-200' }} bg-white px-4 py-3 pr-11 text-sm sm:text-base text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition cursor-pointer"
                            >
                            <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                            </span>
                        </div>
                        @error('tgl_dibutuhkan')
                            <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="id_divisi" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Divisi <span class="text-rose-500">*</span>
                        </label>
                        <select
                            name="id_divisi"
                            id="id_divisi"
                            required
                            class="w-full rounded-xl border {{ $errors->has('id_divisi') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-200' }} bg-white px-4 py-3 text-sm sm:text-base text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition"
                        >
                            <option value="">-- Pilih Divisi --</option>
                            @foreach ($divisiList as $divisi)
                                <option value="{{ $divisi->id_divisi }}" {{ (string) old('id_divisi') === (string) $divisi->id_divisi ? 'selected' : '' }}>
                                    {{ $divisi->nama_divisi }}
                                </option>
                            @endforeach
                        </select>
                        <p id="divisi-pegawai-status" class="mt-1.5 text-xs text-slate-500 hidden"></p>
                        @error('id_divisi')
                            <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <span class="block text-sm font-semibold text-slate-700 mb-2">
                        Jenis Lembur <span class="text-rose-500">*</span>
                    </span>
                    {{-- // TODO: Sesuaikan kode CHAR(1) jika standar database berbeda --}}
                    <div class="grid grid-cols-2 gap-3">
                        <label class="relative cursor-pointer">
                            <input
                                type="radio"
                                name="jenis_lembur"
                                value="1"
                                class="peer sr-only"
                                {{ old('jenis_lembur') === '1' ? 'checked' : '' }}
                                required
                            >
                            <div class="rounded-xl border-2 border-slate-200 bg-white p-3.5 sm:p-4 transition peer-checked:border-indigo-600 peer-checked:bg-indigo-50/70 peer-focus-visible:ring-4 peer-focus-visible:ring-indigo-200 hover:border-slate-300 flex items-center gap-3 min-h-[56px]">
                                <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                </span>
                                <span class="text-sm font-semibold text-slate-900">Hari Kerja</span>
                            </div>
                        </label>

                        <label class="relative cursor-pointer">
                            <input
                                type="radio"
                                name="jenis_lembur"
                                value="2"
                                class="peer sr-only"
                                {{ old('jenis_lembur') === '2' ? 'checked' : '' }}
                            >
                            <div class="rounded-xl border-2 border-slate-200 bg-white p-3.5 sm:p-4 transition peer-checked:border-amber-500 peer-checked:bg-amber-50/70 peer-focus-visible:ring-4 peer-focus-visible:ring-amber-200 hover:border-slate-300 flex items-center gap-3 min-h-[56px]">
                                <span class="w-9 h-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                                    </svg>
                                </span>
                                <span class="text-sm font-semibold text-slate-900">Hari Libur</span>
                            </div>
                        </label>
                    </div>
                    @error('jenis_lembur')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="uraian_lembur" class="block text-sm font-semibold text-slate-700">
                            Uraian Lembur <span class="text-rose-500">*</span>
                        </label>
                        <span id="uraian_counter" class="text-xs font-medium text-slate-500 tabular-nums">
                            0 / 100
                        </span>
                    </div>
                    <textarea
                        name="uraian_lembur"
                        id="uraian_lembur"
                        rows="3"
                        maxlength="100"
                        required
                        placeholder="Keterangan pekerjaan lembur (maks. 100 karakter)"
                        class="w-full rounded-xl border {{ $errors->has('uraian_lembur') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-200' }} bg-white px-4 py-3 text-sm sm:text-base text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition resize-none"
                    >{{ old('uraian_lembur') }}</textarea>
                    @error('uraian_lembur')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-4 pt-2 border-t border-slate-100">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-semibold text-slate-800">Daftar Pegawai Lembur</h3>
                        <span id="detail-count-badge" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                            {{ count($oldDetails) }} Pegawai
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            id="btn-sync-hours"
                            class="px-3 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition flex items-center gap-1.5 cursor-pointer"
                            title="Salin jam mulai & jam selesai baris #1 ke semua baris lainnya"
                        >
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75" />
                            </svg>
                            <span>Samakan Jam Baris #1</span>
                        </button>

                        <button
                            type="button"
                            id="btn-add-detail"
                            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-xs font-semibold shadow-xs transition flex items-center gap-1.5 cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Tambah Pegawai</span>
                        </button>
                    </div>
                </div>

                <div id="detail-rows-container" class="space-y-3.5">
                    @foreach ($oldDetails as $idx => $detail)
                        <div class="detail-row rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-3.5" data-row-index="{{ $idx }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="row-title inline-flex items-center gap-1.5 text-xs font-bold text-indigo-700 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded-lg">
                                    Pegawai #{{ $idx + 1 }}
                                </span>
                                <button
                                    type="button"
                                    class="btn-remove-row px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition cursor-pointer {{ count($oldDetails) <= 1 ? 'hidden' : '' }}"
                                >
                                    Hapus
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5">
                                <div class="md:col-span-5">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                                        Pegawai <span class="text-rose-500">*</span>
                                    </label>
                                    <select
                                        name="details[{{ $idx }}][id_pegawai]"
                                        data-old-pegawai="{{ $detail['id_pegawai'] ?? '' }}"
                                        disabled
                                        required
                                        class="detail-pegawai w-full rounded-xl border {{ $errors->has("details.{$idx}.id_pegawai") ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-200' }} bg-white disabled:bg-slate-100 disabled:text-slate-400 disabled:cursor-not-allowed px-3.5 py-2.5 text-sm text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition"
                                    >
                                        <option value="">-- Pilih Divisi dahulu --</option>
                                    </select>
                                    @error("details.{$idx}.id_pegawai")
                                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-3">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                                        Jam Mulai <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="details[{{ $idx }}][jam_mulai]"
                                        value="{{ $detail['jam_mulai'] ?? '' }}"
                                        placeholder="YYYY-MM-DD HH:MM"
                                        autocomplete="off"
                                        required
                                        class="detail-jam-mulai w-full rounded-xl border {{ $errors->has("details.{$idx}.jam_mulai") ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-200' }} bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition cursor-pointer"
                                    >
                                    @error("details.{$idx}.jam_mulai")
                                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-4">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                                        Jam Selesai <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="details[{{ $idx }}][jam_selesai]"
                                        value="{{ $detail['jam_selesai'] ?? '' }}"
                                        placeholder="YYYY-MM-DD HH:MM"
                                        autocomplete="off"
                                        required
                                        class="detail-jam-selesai w-full rounded-xl border {{ $errors->has("details.{$idx}.jam_selesai") ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-200' }} bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition cursor-pointer"
                                    >
                                    @error("details.{$idx}.jam_selesai")
                                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-2 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 border-t border-slate-100">
                <button
                    type="reset"
                    id="btn-reset"
                    class="w-full sm:w-auto px-5 py-3 rounded-xl border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 active:bg-slate-100 transition cursor-pointer"
                >
                    Reset
                </button>
                <button
                    type="submit"
                    id="btn-submit"
                    class="w-full sm:w-auto px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white text-sm font-semibold shadow-sm focus:outline-none focus:ring-4 focus:ring-indigo-200 transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    <span>Simpan Pengajuan</span>
                </button>
            </div>
        </form>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Riwayat Input Terbaru</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">15 pengajuan terakhir</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-200/80 text-slate-700 shrink-0">
                {{ count($riwayatMaster) }} Transaksi
            </span>
        </div>

        @if (count($riwayatMaster) === 0)
            <div class="p-8 text-center">
                <p class="text-sm font-medium text-slate-700">Belum ada riwayat lembur</p>
                <p class="text-xs text-slate-500 mt-1">Transaksi yang disimpan akan tampil lengkap beserta daftar pegawainya.</p>
            </div>
        @else
            <div class="sm:hidden divide-y divide-slate-100">
                @foreach ($riwayatMaster as $master)
                    @php
                        $jenisKode = trim((string) ($master->jenis_lembur ?? ''));
                        $isHariLibur = $jenisKode === '2';
                        $details = $master->details ?? [];
                    @endphp
                    <article class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-xs font-mono text-slate-400">#{{ $master->id_transaksi }}</p>
                                <p class="text-sm font-bold text-slate-900">{{ $master->nama_divisi ?? '-' }}</p>
                                <p class="text-xs text-slate-500">Tgl Dibutuhkan: {{ $master->tgl_dibutuhkan_fmt ?? $master->tgl_dibutuhkan }}</p>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold shrink-0 {{ $isHariLibur ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-800' }}">
                                {{ $isHariLibur ? 'Hari Libur' : ($jenisKode === '1' ? 'Hari Kerja' : 'Kode ' . $jenisKode) }}
                            </span>
                        </div>

                        <p class="text-xs text-slate-700 bg-slate-50 rounded-lg p-2.5 border border-slate-100">
                            {{ $master->uraian_lembur }}
                        </p>

                        <div class="space-y-1.5">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                Pegawai ({{ count($details) }})
                            </p>
                            @foreach ($details as $det)
                                <div class="rounded-lg border border-slate-200/80 bg-white px-3 py-2 text-xs">
                                    <div class="font-semibold text-slate-800">
                                        {{ $det->nama_pegawai ?? ('NIK #' . $det->id_pegawai) }}
                                        <span class="font-normal text-slate-500">({{ $det->jabatan ?? '-' }})</span>
                                    </div>
                                    <div class="text-slate-600 mt-0.5">
                                        {{ $det->jam_mulai }} &rarr; {{ $det->jam_selesai }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1">
                            <span>User: {{ $master->user_create ?? '-' }}</span>
                            <span>{{ $master->tgl_insert ?? '-' }}</span>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="px-4 py-3 whitespace-nowrap">ID</th>
                            <th class="px-4 py-3 whitespace-nowrap">Tgl &amp; Divisi</th>
                            <th class="px-4 py-3 whitespace-nowrap">Jenis</th>
                            <th class="px-4 py-3">Uraian Lembur</th>
                            <th class="px-4 py-3">Daftar Pegawai &amp; Jam</th>
                            <th class="px-4 py-3 whitespace-nowrap">Input</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm align-top">
                        @foreach ($riwayatMaster as $master)
                            @php
                                $jenisKode = trim((string) ($master->jenis_lembur ?? ''));
                                $isHariLibur = $jenisKode === '2';
                                $details = $master->details ?? [];
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3.5 font-mono text-xs text-slate-500 whitespace-nowrap">
                                    #{{ $master->id_transaksi }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <p class="font-semibold text-slate-900">{{ $master->nama_divisi ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">{{ $master->tgl_dibutuhkan_fmt ?? $master->tgl_dibutuhkan }}</p>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $isHariLibur ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-800' }}">
                                        {{ $isHariLibur ? 'Hari Libur' : ($jenisKode === '1' ? 'Hari Kerja' : 'Kode ' . $jenisKode) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-700 max-w-xs">
                                    {{ $master->uraian_lembur }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="space-y-1.5">
                                        @forelse ($details as $det)
                                            <div class="rounded-lg border border-slate-200 bg-slate-50/70 px-2.5 py-1.5 text-xs">
                                                <span class="font-semibold text-slate-900">
                                                    {{ $det->nama_pegawai ?? ('NIK #' . $det->id_pegawai) }}
                                                </span>
                                                <span class="text-slate-500">({{ $det->jabatan ?? '-' }})</span>
                                                <div class="text-slate-600 mt-0.5">
                                                    {{ $det->jam_mulai }} s/d {{ $det->jam_selesai }}
                                                </div>
                                            </div>
                                        @empty
                                            <span class="text-xs text-slate-400">-</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-xs text-slate-500">
                                    <div>{{ $master->user_create ?? '-' }}</div>
                                    <div>{{ $master->tgl_insert ?? '-' }}</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <template id="detail-row-template">
        <div class="detail-row rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-3.5" data-row-index="__IDX__">
            <div class="flex items-center justify-between gap-2">
                <span class="row-title inline-flex items-center gap-1.5 text-xs font-bold text-indigo-700 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded-lg">
                    Pegawai #__NUM__
                </span>
                <button
                    type="button"
                    class="btn-remove-row px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition cursor-pointer"
                >
                    Hapus
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5">
                <div class="md:col-span-5">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Pegawai <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="details[__IDX__][id_pegawai]"
                        disabled
                        required
                        class="detail-pegawai w-full rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 bg-white disabled:bg-slate-100 disabled:text-slate-400 disabled:cursor-not-allowed px-3.5 py-2.5 text-sm text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition"
                    >
                        <option value="">-- Pilih Divisi dahulu --</option>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Jam Mulai <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="details[__IDX__][jam_mulai]"
                        placeholder="YYYY-MM-DD HH:MM"
                        autocomplete="off"
                        required
                        class="detail-jam-mulai w-full rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition cursor-pointer"
                    >
                </div>

                <div class="md:col-span-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Jam Selesai <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="details[__IDX__][jam_selesai]"
                        placeholder="YYYY-MM-DD HH:MM"
                        autocomplete="off"
                        required
                        class="detail-jam-selesai w-full rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition cursor-pointer"
                    >
                </div>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const pegawaiUrlTemplate = @json(route('api.pegawai.by_divisi', ['id_divisi' => '__ID_DIVISI__'], false));

        const form = document.getElementById('form-lembur-master-detail');
        const tglInput = document.getElementById('tgl_dibutuhkan');
        const divisiSelect = document.getElementById('id_divisi');
        const divisiPegawaiStatus = document.getElementById('divisi-pegawai-status');
        const uraianInput = document.getElementById('uraian_lembur');
        const uraianCounter = document.getElementById('uraian_counter');
        const detailContainer = document.getElementById('detail-rows-container');
        const rowTemplate = document.getElementById('detail-row-template');
        const detailCountBadge = document.getElementById('detail-count-badge');
        const btnAddDetail = document.getElementById('btn-add-detail');
        const btnSyncHours = document.getElementById('btn-sync-hours');
        const btnReset = document.getElementById('btn-reset');
        const btnSubmit = document.getElementById('btn-submit');

        let cachedPegawaiList = [];
        let isLoadingPegawai = false;
        let nextRowIndex = detailContainer.querySelectorAll('.detail-row').length;
        const rowPickers = new WeakMap();

        const updateUraianCounter = () => {
            const len = uraianInput.value.length;
            uraianCounter.textContent = `${len} / 100`;
            uraianCounter.classList.toggle('text-rose-600', len >= 95);
            uraianCounter.classList.toggle('text-slate-500', len < 95);
        };
        uraianInput.addEventListener('input', updateUraianCounter);
        updateUraianCounter();

        const setDivisiStatus = (message, isError = false) => {
            if (!message) {
                divisiPegawaiStatus.textContent = '';
                divisiPegawaiStatus.classList.add('hidden');
                return;
            }
            divisiPegawaiStatus.textContent = message;
            divisiPegawaiStatus.classList.remove('hidden', 'text-slate-500', 'text-rose-600');
            divisiPegawaiStatus.classList.add(isError ? 'text-rose-600' : 'text-slate-500');
        };

        const populatePegawaiSelect = (selectEl, selectedValue = '') => {
            const currentVal = selectedValue !== '' ? String(selectedValue) : selectEl.value;
            selectEl.innerHTML = '';

            if (!divisiSelect.value) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = '-- Pilih Divisi dahulu --';
                selectEl.appendChild(opt);
                selectEl.disabled = true;
                return;
            }

            if (isLoadingPegawai) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = 'Memuat daftar pegawai...';
                selectEl.appendChild(opt);
                selectEl.disabled = true;
                return;
            }

            if (cachedPegawaiList.length === 0) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = '-- Tidak ada pegawai pada divisi ini --';
                selectEl.appendChild(opt);
                selectEl.disabled = true;
                return;
            }

            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = '-- Pilih Pegawai --';
            selectEl.appendChild(defaultOpt);

            cachedPegawaiList.forEach((pegawai) => {
                const opt = document.createElement('option');
                opt.value = pegawai.nik_id;
                const jabatanText = pegawai.jabatan ? pegawai.jabatan : '-';
                opt.textContent = `${pegawai.nama_pegawai} (${jabatanText})`;
                if (currentVal && String(pegawai.nik_id) === currentVal) {
                    opt.selected = true;
                }
                selectEl.appendChild(opt);
            });

            selectEl.disabled = false;
        };

        const refreshAllPegawaiSelects = (useOldAttributes = false) => {
            detailContainer.querySelectorAll('.detail-pegawai').forEach((selectEl) => {
                const oldVal = useOldAttributes ? (selectEl.dataset.oldPegawai || '') : '';
                populatePegawaiSelect(selectEl, oldVal);
                if (useOldAttributes) {
                    delete selectEl.dataset.oldPegawai;
                }
            });
        };

        const fetchPegawaiByDivisi = async (divisiId, useOldAttributes = false) => {
            cachedPegawaiList = [];

            if (!divisiId) {
                isLoadingPegawai = false;
                setDivisiStatus('');
                refreshAllPegawaiSelects(false);
                return;
            }

            isLoadingPegawai = true;
            setDivisiStatus('Mengambil daftar pegawai...');
            refreshAllPegawaiSelects(false);

            try {
                const url = pegawaiUrlTemplate.replace('__ID_DIVISI__', encodeURIComponent(divisiId));
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const data = await response.json();
                cachedPegawaiList = Array.isArray(data) ? data : [];
                isLoadingPegawai = false;
                setDivisiStatus(
                    cachedPegawaiList.length === 0
                        ? 'Tidak ditemukan pegawai di divisi terpilih.'
                        : `${cachedPegawaiList.length} pegawai tersedia.`
                );
                refreshAllPegawaiSelects(useOldAttributes);
            } catch (err) {
                isLoadingPegawai = false;
                cachedPegawaiList = [];
                setDivisiStatus('Gagal memuat data pegawai.', true);
                refreshAllPegawaiSelects(false);
            }
        };

        const syncMinDateForRow = (rowEl, minDateValue) => {
            const state = rowPickers.get(rowEl);
            if (!state) return;

            state.jamSelesaiPicker.set('minDate', minDateValue || null);
            if (minDateValue && state.jamSelesaiPicker.selectedDates.length > 0) {
                const minTime = new Date(minDateValue.replace(' ', 'T')).getTime();
                const endTime = state.jamSelesaiPicker.selectedDates[0].getTime();
                if (!Number.isNaN(minTime) && endTime <= minTime) {
                    state.jamSelesaiPicker.clear();
                    state.jamSelesaiAutoFilled = false;
                }
            }
        };

        const initRowPickers = (rowEl, autofillFromMaster = false) => {
            const jamMulaiEl = rowEl.querySelector('.detail-jam-mulai');
            const jamSelesaiEl = rowEl.querySelector('.detail-jam-selesai');

            const state = {
                jamMulaiAutoFilled: false,
                jamSelesaiAutoFilled: false,
                jamMulaiPicker: null,
                jamSelesaiPicker: null
            };

            state.jamSelesaiPicker = flatpickr(jamSelesaiEl, {
                enableTime: true,
                time_24hr: true,
                dateFormat: 'Y-m-d H:i',
                disableMobile: true,
                minDate: jamMulaiEl.value || null,
                onOpen: (_selectedDates, _dateStr, instance) => {
                    if (!jamSelesaiEl.value && (jamMulaiEl.value || tglInput.value)) {
                        instance.jumpToDate(jamMulaiEl.value || tglInput.value);
                    }
                },
                onChange: () => {
                    state.jamSelesaiAutoFilled = false;
                }
            });

            state.jamMulaiPicker = flatpickr(jamMulaiEl, {
                enableTime: true,
                time_24hr: true,
                dateFormat: 'Y-m-d H:i',
                disableMobile: true,
                onOpen: (_selectedDates, _dateStr, instance) => {
                    if (!jamMulaiEl.value && tglInput.value) {
                        instance.jumpToDate(tglInput.value);
                    }
                },
                onChange: (_selectedDates, dateStr) => {
                    state.jamMulaiAutoFilled = false;
                    syncMinDateForRow(rowEl, dateStr || null);
                }
            });

            rowPickers.set(rowEl, state);

            if (autofillFromMaster) {
                const firstRow = detailContainer.querySelector('.detail-row');
                const firstMulai = firstRow ? firstRow.querySelector('.detail-jam-mulai')?.value : '';
                const firstSelesai = firstRow ? firstRow.querySelector('.detail-jam-selesai')?.value : '';

                if (firstMulai && firstSelesai && firstRow !== rowEl) {
                    state.jamMulaiPicker.setDate(firstMulai, false);
                    state.jamSelesaiPicker.setDate(firstSelesai, false);
                    state.jamMulaiAutoFilled = true;
                    state.jamSelesaiAutoFilled = true;
                    syncMinDateForRow(rowEl, firstMulai);
                } else if (tglInput.value) {
                    state.jamMulaiPicker.setDate(`${tglInput.value} 17:00`, false);
                    state.jamSelesaiPicker.setDate(`${tglInput.value} 20:00`, false);
                    state.jamMulaiAutoFilled = true;
                    state.jamSelesaiAutoFilled = true;
                    syncMinDateForRow(rowEl, `${tglInput.value} 17:00`);
                }
            }
        };

        const updateRowTitlesAndControls = () => {
            const rows = detailContainer.querySelectorAll('.detail-row');
            detailCountBadge.textContent = `${rows.length} Pegawai`;

            rows.forEach((rowEl, index) => {
                const titleEl = rowEl.querySelector('.row-title');
                const removeBtn = rowEl.querySelector('.btn-remove-row');
                if (titleEl) {
                    titleEl.textContent = `Pegawai #${index + 1}`;
                }
                if (removeBtn) {
                    removeBtn.classList.toggle('hidden', rows.length <= 1);
                }
            });
        };

        const bindRemoveEvent = (rowEl) => {
            const removeBtn = rowEl.querySelector('.btn-remove-row');
            if (!removeBtn) return;

            removeBtn.addEventListener('click', () => {
                const rows = detailContainer.querySelectorAll('.detail-row');
                if (rows.length <= 1) return;

                const state = rowPickers.get(rowEl);
                if (state) {
                    state.jamMulaiPicker.destroy();
                    state.jamSelesaiPicker.destroy();
                }
                rowEl.remove();
                updateRowTitlesAndControls();
            });
        };

        detailContainer.querySelectorAll('.detail-row').forEach((rowEl) => {
            initRowPickers(rowEl, false);
            bindRemoveEvent(rowEl);
        });
        updateRowTitlesAndControls();

        const autofillAllEmptyDetailHours = (dateStr) => {
            if (!dateStr) return;

            detailContainer.querySelectorAll('.detail-row').forEach((rowEl) => {
                const state = rowPickers.get(rowEl);
                const jamMulaiEl = rowEl.querySelector('.detail-jam-mulai');
                const jamSelesaiEl = rowEl.querySelector('.detail-jam-selesai');
                if (!state) return;

                if (!jamMulaiEl.value || state.jamMulaiAutoFilled) {
                    state.jamMulaiPicker.setDate(`${dateStr} 17:00`, false);
                    state.jamMulaiAutoFilled = true;
                }

                if (!jamSelesaiEl.value || state.jamSelesaiAutoFilled) {
                    state.jamSelesaiPicker.setDate(`${dateStr} 20:00`, false);
                    state.jamSelesaiAutoFilled = true;
                }

                syncMinDateForRow(rowEl, jamMulaiEl.value || null);
            });
        };

        const tglPicker = flatpickr(tglInput, {
            dateFormat: 'Y-m-d',
            defaultDate: tglInput.value || new Date(),
            disableMobile: true,
            onChange: (_selectedDates, dateStr) => {
                autofillAllEmptyDetailHours(dateStr);
            }
        });

        btnAddDetail.addEventListener('click', () => {
            const idx = nextRowIndex++;
            const num = detailContainer.querySelectorAll('.detail-row').length + 1;
            const html = rowTemplate.innerHTML
                .replaceAll('__IDX__', String(idx))
                .replaceAll('__NUM__', String(num));

            const wrapper = document.createElement('div');
            wrapper.innerHTML = html.trim();
            const newRow = wrapper.firstElementChild;

            detailContainer.appendChild(newRow);
            populatePegawaiSelect(newRow.querySelector('.detail-pegawai'), '');
            initRowPickers(newRow, true);
            bindRemoveEvent(newRow);
            updateRowTitlesAndControls();
        });

        btnSyncHours.addEventListener('click', () => {
            const rows = detailContainer.querySelectorAll('.detail-row');
            if (rows.length === 0) return;

            const firstRow = rows[0];
            const firstMulai = firstRow.querySelector('.detail-jam-mulai')?.value;
            const firstSelesai = firstRow.querySelector('.detail-jam-selesai')?.value;

            if (!firstMulai && !firstSelesai) {
                if (tglInput.value) {
                    autofillAllEmptyDetailHours(tglInput.value);
                }
                return;
            }

            rows.forEach((rowEl, idx) => {
                if (idx === 0) return;
                const state = rowPickers.get(rowEl);
                if (!state) return;

                if (firstMulai) {
                    state.jamMulaiPicker.setDate(firstMulai, false);
                    state.jamMulaiAutoFilled = false;
                    syncMinDateForRow(rowEl, firstMulai);
                }
                if (firstSelesai) {
                    state.jamSelesaiPicker.setDate(firstSelesai, false);
                    state.jamSelesaiAutoFilled = false;
                }
            });
        });

        divisiSelect.addEventListener('change', () => {
            fetchPegawaiByDivisi(divisiSelect.value, false);
        });

        if (divisiSelect.value) {
            fetchPegawaiByDivisi(divisiSelect.value, true);
        }

        btnReset.addEventListener('click', () => {
            setTimeout(() => {
                tglPicker.setDate(new Date(), false);
                cachedPegawaiList = [];
                setDivisiStatus('');

                const rows = Array.from(detailContainer.querySelectorAll('.detail-row'));
                rows.forEach((rowEl, idx) => {
                    const state = rowPickers.get(rowEl);
                    if (idx > 0) {
                        if (state) {
                            state.jamMulaiPicker.destroy();
                            state.jamSelesaiPicker.destroy();
                        }
                        rowEl.remove();
                    } else if (state) {
                        state.jamMulaiPicker.clear();
                        state.jamSelesaiPicker.clear();
                        state.jamMulaiAutoFilled = false;
                        state.jamSelesaiAutoFilled = false;
                        syncMinDateForRow(rowEl, null);
                    }
                });

                refreshAllPegawaiSelects(false);
                updateRowTitlesAndControls();
                updateUraianCounter();
            }, 0);
        });

        form.addEventListener('submit', () => {
            btnSubmit.disabled = true;
            btnSubmit.querySelector('span').textContent = 'Menyimpan...';
        });
    });
</script>
@endpush
