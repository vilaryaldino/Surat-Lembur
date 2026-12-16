@extends('layouts.app')

@section('title', 'Pengajuan Surat Lembur - Konsep 1 (Single Data)')
@section('subtitle', 'Konsep 1 • Single Data (1 Pegawai & 1 Tanggal Lembur)')

@section('content')
    {{-- Form Card --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100 bg-slate-50/70">
            <h2 class="text-base font-semibold text-slate-900">Form Pengajuan Lembur (Single Data)</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Lengkapi data sesuai urutan di bawah ini untuk mengajukan lembur 1 pegawai.
            </p>
        </div>

        <form id="form-lembur-single" action="{{ route('lembur.single.store') }}" method="POST" class="p-4 sm:p-6 space-y-5">
            @csrf

            {{-- 1. Tanggal Dibutuhkan --}}
            <div>
                <label for="tgl_dibutuhkan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    1. Tanggal Dibutuhkan <span class="text-rose-500">*</span>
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

            {{-- 2. Divisi & 3. Pegawai --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                {{-- 2. Divisi --}}
                <div>
                    <label for="id_divisi" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        2. Divisi <span class="text-rose-500">*</span>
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
                    @error('id_divisi')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 3. Pegawai --}}
                <div>
                    <label for="id_pegawai" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        3. Pegawai <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="id_pegawai"
                        id="id_pegawai"
                        disabled
                        required
                        class="w-full rounded-xl border {{ $errors->has('id_pegawai') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-200' }} bg-white disabled:bg-slate-100 disabled:text-slate-400 disabled:cursor-not-allowed px-4 py-3 text-sm sm:text-base text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition"
                    >
                        <option value="">-- Pilih Divisi terlebih dahulu --</option>
                    </select>
                    <p id="pegawai-status" class="mt-1.5 text-xs text-slate-500 hidden"></p>
                    @error('id_pegawai')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- 4. Jenis Lembur --}}
            <div>
                <span class="block text-sm font-semibold text-slate-700 mb-2">
                    4. Jenis Lembur <span class="text-rose-500">*</span>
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
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Hari Kerja</p>
                                <p class="text-xs text-slate-500">Kode: 1</p>
                            </div>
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
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Hari Libur</p>
                                <p class="text-xs text-slate-500">Kode: 2</p>
                            </div>
                        </div>
                    </label>
                </div>
                @error('jenis_lembur')
                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- 5. Uraian Lembur --}}
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="uraian_lembur" class="block text-sm font-semibold text-slate-700">
                        5. Uraian Lembur <span class="text-rose-500">*</span>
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
                    placeholder="Tuliskan pekerjaan yang dilakukan saat lembur (maks. 100 karakter)..."
                    class="w-full rounded-xl border {{ $errors->has('uraian_lembur') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-200' }} bg-white px-4 py-3 text-sm sm:text-base text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition resize-none"
                >{{ old('uraian_lembur') }}</textarea>
                @error('uraian_lembur')
                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- 6. Jam Mulai & 7. Jam Selesai --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                {{-- 6. Jam Mulai --}}
                <div>
                    <label for="jam_mulai" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        6. Jam Mulai (24 Jam) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="text"
                            name="jam_mulai"
                            id="jam_mulai"
                            value="{{ old('jam_mulai') }}"
                            placeholder="YYYY-MM-DD HH:MM"
                            autocomplete="off"
                            required
                            class="w-full rounded-xl border {{ $errors->has('jam_mulai') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-200' }} bg-white px-4 py-3 pr-11 text-sm sm:text-base text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition cursor-pointer"
                        >
                        <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    @error('jam_mulai')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 7. Jam Selesai --}}
                <div>
                    <label for="jam_selesai" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        7. Jam Selesai (24 Jam) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="text"
                            name="jam_selesai"
                            id="jam_selesai"
                            value="{{ old('jam_selesai') }}"
                            placeholder="YYYY-MM-DD HH:MM"
                            autocomplete="off"
                            required
                            class="w-full rounded-xl border {{ $errors->has('jam_selesai') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-200' }} bg-white px-4 py-3 pr-11 text-sm sm:text-base text-slate-900 shadow-xs focus:outline-none focus:ring-4 transition cursor-pointer"
                        >
                        <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    @error('jam_selesai')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="pt-2 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                <button
                    type="reset"
                    id="btn-reset"
                    class="w-full sm:w-auto px-5 py-3 rounded-xl border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 active:bg-slate-100 transition cursor-pointer"
                >
                    Reset Form
                </button>
                <button
                    type="submit"
                    id="btn-submit"
                    class="w-full sm:w-auto px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white text-sm font-semibold shadow-sm focus:outline-none focus:ring-4 focus:ring-indigo-200 transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    <span>Simpan Pengajuan Lembur</span>
                </button>
            </div>
        </form>
    </section>

    {{-- Riwayat Input Terbaru (15 Data Terakhir) --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Riwayat Input Terbaru (Single Data)</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Menampilkan maksimal 15 transaksi terakhir dari tabel DATA_LEMBUR_PEGAWAI.
                </p>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-200/80 text-slate-700 shrink-0">
                {{ count($riwayatLembur) }} Data
            </span>
        </div>

        @if (count($riwayatLembur) === 0)
            <div class="p-8 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                    </svg>
                </div>
                <p class="text-sm font-medium text-slate-700">Belum ada data riwayat lembur</p>
                <p class="text-xs text-slate-500 mt-1">Data pengajuan yang baru disimpan akan tampil di sini.</p>
            </div>
        @else
            {{-- Mobile View: Card List --}}
            <div class="sm:hidden divide-y divide-slate-100">
                @foreach ($riwayatLembur as $item)
                    @php
                        $jenisKode = trim((string) ($item->jenis_lembur ?? ''));
                        $isHariLibur = $jenisKode === '2';
                    @endphp
                    <article class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-sm font-bold text-slate-900">
                                    {{ $item->nama_pegawai ?? ('NIK #' . $item->id_pegawai) }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $item->jabatan ?? '-' }} &bull; {{ $item->nama_divisi ?? '-' }}
                                </p>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold shrink-0 {{ $isHariLibur ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-800' }}">
                                {{ $isHariLibur ? 'Hari Libur' : ($jenisKode === '1' ? 'Hari Kerja' : 'Kode ' . $jenisKode) }}
                            </span>
                        </div>

                        <p class="text-xs text-slate-700 bg-slate-50 rounded-lg p-2.5 border border-slate-100">
                            {{ $item->uraian_lembur }}
                        </p>

                        <div class="grid grid-cols-2 gap-2 text-xs text-slate-600">
                            <div>
                                <span class="text-slate-400 block">Tgl Dibutuhkan</span>
                                <span class="font-medium text-slate-800">{{ $item->tgl_dibutuhkan_fmt ?? $item->tgl_dibutuhkan }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">ID Transaksi</span>
                                <span class="font-medium text-slate-800">#{{ $item->id_transaksi }}</span>
                            </div>
                            <div class="col-span-2">
                                <span class="text-slate-400 block">Waktu Lembur</span>
                                <span class="font-medium text-slate-800">{{ $item->jam_mulai }} &rarr; {{ $item->jam_selesai }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Desktop View: Table --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="px-4 py-3 whitespace-nowrap">ID</th>
                            <th class="px-4 py-3 whitespace-nowrap">Tgl Dibutuhkan</th>
                            <th class="px-4 py-3">Pegawai &amp; Divisi</th>
                            <th class="px-4 py-3 whitespace-nowrap">Jenis</th>
                            <th class="px-4 py-3">Uraian Lembur</th>
                            <th class="px-4 py-3 whitespace-nowrap">Jam Mulai - Selesai</th>
                            <th class="px-4 py-3 whitespace-nowrap">Input</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach ($riwayatLembur as $item)
                            @php
                                $jenisKode = trim((string) ($item->jenis_lembur ?? ''));
                                $isHariLibur = $jenisKode === '2';
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3.5 font-mono text-xs text-slate-500 whitespace-nowrap">
                                    #{{ $item->id_transaksi }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap font-medium text-slate-800">
                                    {{ $item->tgl_dibutuhkan_fmt ?? $item->tgl_dibutuhkan }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-slate-900">
                                        {{ $item->nama_pegawai ?? ('NIK #' . $item->id_pegawai) }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        {{ $item->jabatan ?? '-' }} &bull; {{ $item->nama_divisi ?? '-' }}
                                    </p>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $isHariLibur ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-800' }}">
                                        {{ $isHariLibur ? 'Hari Libur' : ($jenisKode === '1' ? 'Hari Kerja' : 'Kode ' . $jenisKode) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-700 max-w-xs">
                                    {{ $item->uraian_lembur }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-xs text-slate-700 font-medium">
                                    <div>{{ $item->jam_mulai }}</div>
                                    <div class="text-slate-400">s/d {{ $item->jam_selesai }}</div>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-xs text-slate-500">
                                    <div>{{ $item->user_create ?? '-' }}</div>
                                    <div>{{ $item->tgl_insert ?? '-' }}</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const pegawaiUrlTemplate = @json(route('api.pegawai.by_divisi', ['id_divisi' => '__ID_DIVISI__']));
        const oldPegawaiId = @json(old('id_pegawai'));

        const divisiSelect = document.getElementById('id_divisi');
        const pegawaiSelect = document.getElementById('id_pegawai');
        const pegawaiStatus = document.getElementById('pegawai-status');

        const uraianInput = document.getElementById('uraian_lembur');
        const uraianCounter = document.getElementById('uraian_counter');

        const tglInput = document.getElementById('tgl_dibutuhkan');
        const jamMulaiInput = document.getElementById('jam_mulai');
        const jamSelesaiInput = document.getElementById('jam_selesai');

        const form = document.getElementById('form-lembur-single');
        const btnSubmit = document.getElementById('btn-submit');
        const btnReset = document.getElementById('btn-reset');

        const updateUraianCounter = () => {
            const len = uraianInput.value.length;
            uraianCounter.textContent = `${len} / 100`;
            uraianCounter.classList.toggle('text-rose-600', len >= 95);
            uraianCounter.classList.toggle('text-slate-500', len < 95);
        };
        uraianInput.addEventListener('input', updateUraianCounter);
        updateUraianCounter();

        let jamMulaiAutoFilled = false;
        let jamSelesaiAutoFilled = false;

        const jamSelesaiPicker = flatpickr(jamSelesaiInput, {
            enableTime: true,
            time_24hr: true,
            dateFormat: 'Y-m-d H:i',
            disableMobile: true,
            minDate: jamMulaiInput.value || null,
            onOpen: (_selectedDates, _dateStr, instance) => {
                if (!jamSelesaiInput.value && (jamMulaiInput.value || tglInput.value)) {
                    instance.jumpToDate(jamMulaiInput.value || tglInput.value);
                }
            },
            onChange: () => {
                jamSelesaiAutoFilled = false;
            }
        });

        const syncMinDateJamSelesai = (minDateValue) => {
            jamSelesaiPicker.set('minDate', minDateValue || null);

            if (minDateValue && jamSelesaiPicker.selectedDates.length > 0) {
                const minTime = new Date(minDateValue.replace(' ', 'T')).getTime();
                const endTime = jamSelesaiPicker.selectedDates[0].getTime();
                if (!Number.isNaN(minTime) && endTime <= minTime) {
                    jamSelesaiPicker.clear();
                    jamSelesaiAutoFilled = false;
                }
            }
        };

        const jamMulaiPicker = flatpickr(jamMulaiInput, {
            enableTime: true,
            time_24hr: true,
            dateFormat: 'Y-m-d H:i',
            disableMobile: true,
            onOpen: (_selectedDates, _dateStr, instance) => {
                if (!jamMulaiInput.value && tglInput.value) {
                    instance.jumpToDate(tglInput.value);
                }
            },
            onChange: (_selectedDates, dateStr) => {
                jamMulaiAutoFilled = false;
                syncMinDateJamSelesai(dateStr || null);
            }
        });

        const autofillJamDariTanggal = (dateStr) => {
            if (!dateStr) return;

            if (!jamMulaiInput.value || jamMulaiAutoFilled) {
                jamMulaiPicker.setDate(`${dateStr} 17:00`, false);
                jamMulaiAutoFilled = true;
            }

            if (!jamSelesaiInput.value || jamSelesaiAutoFilled) {
                jamSelesaiPicker.setDate(`${dateStr} 20:00`, false);
                jamSelesaiAutoFilled = true;
            }

            syncMinDateJamSelesai(jamMulaiInput.value || null);
        };

        const tglPicker = flatpickr(tglInput, {
            dateFormat: 'Y-m-d',
            defaultDate: tglInput.value || new Date(),
            disableMobile: true,
            onChange: (_selectedDates, dateStr) => {
                autofillJamDariTanggal(dateStr);
            }
        });

        const setPegawaiStatus = (message, isError = false) => {
            if (!message) {
                pegawaiStatus.textContent = '';
                pegawaiStatus.classList.add('hidden');
                return;
            }
            pegawaiStatus.textContent = message;
            pegawaiStatus.classList.remove('hidden', 'text-slate-500', 'text-rose-600');
            pegawaiStatus.classList.add(isError ? 'text-rose-600' : 'text-slate-500');
        };

        const resetPegawaiSelect = (placeholderText) => {
            pegawaiSelect.innerHTML = '';
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = placeholderText;
            pegawaiSelect.appendChild(opt);
            pegawaiSelect.disabled = true;
        };

        const loadPegawaiByDivisi = async (divisiId, selectedPegawaiId = null) => {
            if (!divisiId) {
                resetPegawaiSelect('-- Pilih Divisi terlebih dahulu --');
                setPegawaiStatus('');
                return;
            }

            resetPegawaiSelect('Memuat daftar pegawai...');
            setPegawaiStatus('Mengambil data pegawai...');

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
                pegawaiSelect.innerHTML = '';

                if (!Array.isArray(data) || data.length === 0) {
                    resetPegawaiSelect('-- Tidak ada pegawai pada divisi ini --');
                    setPegawaiStatus('Tidak ditemukan pegawai aktif di divisi terpilih.');
                    return;
                }

                const defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.textContent = '-- Pilih Pegawai --';
                pegawaiSelect.appendChild(defaultOption);

                data.forEach((pegawai) => {
                    const option = document.createElement('option');
                    option.value = pegawai.nik_id;
                    const jabatanText = pegawai.jabatan ? pegawai.jabatan : '-';
                    option.textContent = `${pegawai.nama_pegawai} (${jabatanText})`;

                    if (selectedPegawaiId !== null && String(pegawai.nik_id) === String(selectedPegawaiId)) {
                        option.selected = true;
                    }
                    pegawaiSelect.appendChild(option);
                });

                pegawaiSelect.disabled = false;
                setPegawaiStatus('');
            } catch (err) {
                resetPegawaiSelect('-- Gagal memuat pegawai --');
                setPegawaiStatus('Gagal mengambil data pegawai. Silakan coba lagi.', true);
            }
        };

        divisiSelect.addEventListener('change', () => {
            loadPegawaiByDivisi(divisiSelect.value, null);
        });

        if (divisiSelect.value) {
            loadPegawaiByDivisi(divisiSelect.value, oldPegawaiId);
        }

        btnReset.addEventListener('click', () => {
            setTimeout(() => {
                tglPicker.setDate(new Date(), false);
                jamMulaiPicker.clear();
                jamSelesaiPicker.clear();
                jamMulaiAutoFilled = false;
                jamSelesaiAutoFilled = false;
                syncMinDateJamSelesai(null);
                resetPegawaiSelect('-- Pilih Divisi terlebih dahulu --');
                setPegawaiStatus('');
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
