<?php

namespace App\Http\Controllers;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class LemburMasterDetailController extends Controller
{
    /**
     * Ambil koneksi database Oracle.
     */
    private function oracle(): ConnectionInterface
    {
        return DB::connection('oracle');
    }

    /**
     * Tampilkan halaman pengajuan surat lembur (Konsep 2: Master-Detail)
     * beserta daftar divisi dan 15 riwayat transaksi master-detail terbaru.
     */
    public function index(): View
    {
        $divisiList = [];
        $riwayatMaster = [];
        $dbError = null;

        try {
            $oracle = $this->oracle();

            $divisiList = $oracle->select(
                'SELECT ID_DIVISI, NAMA_DIVISI FROM M_DIVISI ORDER BY NAMA_DIVISI ASC'
            );

            $riwayatMaster = $oracle->select("
                SELECT * FROM (
                    SELECT
                        m.ID_TRANSAKSI,
                        m.ID_DIVISI,
                        d.NAMA_DIVISI,
                        TO_CHAR(m.TGL_DIBUTUHKAN, 'YYYY-MM-DD') AS tgl_dibutuhkan,
                        TO_CHAR(m.TGL_DIBUTUHKAN, 'DD/MM/YYYY') AS tgl_dibutuhkan_fmt,
                        m.JENIS_LEMBUR,
                        m.URAIAN_LEMBUR,
                        TO_CHAR(m.TGL_INSERT, 'DD/MM/YYYY HH24:MI') AS tgl_insert,
                        m.USER_CREATE
                    FROM LEMBUR_M m
                    LEFT JOIN M_DIVISI d ON d.ID_DIVISI = m.ID_DIVISI
                    ORDER BY m.ID_TRANSAKSI DESC
                ) WHERE ROWNUM <= 15
            ");

            if (! empty($riwayatMaster)) {
                $masterIds = array_map(fn ($row) => (int) $row->id_transaksi, $riwayatMaster);
                $placeholders = implode(',', array_fill(0, count($masterIds), '?'));

                $detailRows = $oracle->select("
                    SELECT
                        ld.ID_TRANSAKSI,
                        ld.ID_DETAIL,
                        TO_CHAR(ld.TGL_DIBUTUHKAN, 'DD/MM/YYYY') AS tgl_dibutuhkan_fmt,
                        ld.ID_PEGAWAI,
                        p.NAMA_PEGAWAI,
                        j.JABATAN,
                        TO_CHAR(ld.JAM_MULAI, 'DD/MM/YYYY HH24:MI') AS jam_mulai,
                        TO_CHAR(ld.JAM_SELESAI, 'DD/MM/YYYY HH24:MI') AS jam_selesai
                    FROM LEMBUR_D ld
                    LEFT JOIN MST_PEGAWAI p ON p.NIK_ID = ld.ID_PEGAWAI
                    LEFT JOIN MST_JABATAN j ON j.ID_JABATAN = p.ID_JABATAN
                    WHERE ld.ID_TRANSAKSI IN ({$placeholders})
                    ORDER BY ld.ID_TRANSAKSI DESC, ld.ID_DETAIL ASC
                ", $masterIds);

                $detailsByMaster = [];
                foreach ($detailRows as $detail) {
                    $key = (string) $detail->id_transaksi;
                    $detailsByMaster[$key][] = $detail;
                }

                foreach ($riwayatMaster as $master) {
                    $key = (string) $master->id_transaksi;
                    $master->details = $detailsByMaster[$key] ?? [];
                }
            }
        } catch (\Throwable $e) {
            Log::error('Gagal memuat data awal LemburMasterDetailController', [
                'error' => $e->getMessage(),
            ]);
            $dbError = 'Koneksi database Oracle bermasalah: ' . $e->getMessage();
        }

        return view('lembur.master-detail', [
            'divisiList' => $divisiList,
            'riwayatMaster' => $riwayatMaster,
            'dbError' => $dbError,
        ]);
    }

    /**
     * Validasi dan simpan pengajuan lembur master-detail ke LEMBUR_M dan LEMBUR_D.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tgl_dibutuhkan' => ['required', 'date_format:Y-m-d'],
            'id_divisi' => ['required', 'integer'],
            'jenis_lembur' => ['required', 'in:1,2'],
            'uraian_lembur' => ['required', 'string', 'max:100'],
            'details' => ['required', 'array', 'min:1'],
            'details.*.id_pegawai' => ['required', 'integer'],
            'details.*.jam_mulai' => ['required', 'date_format:Y-m-d H:i'],
            'details.*.jam_selesai' => ['required', 'date_format:Y-m-d H:i', 'after:details.*.jam_mulai'],
        ], [
            'required' => ':attribute wajib diisi.',
            'date_format' => 'Format :attribute tidak sesuai.',
            'integer' => ':attribute harus berupa angka yang valid.',
            'string' => ':attribute harus berupa teks.',
            'in' => 'Pilihan :attribute tidak valid.',
            'uraian_lembur.max' => 'Uraian lembur maksimal 100 karakter.',
            'details.required' => 'Minimal harus ada 1 pegawai lembur.',
            'details.min' => 'Minimal harus ada 1 pegawai lembur.',
            'details.*.id_pegawai.required' => 'Pegawai pada setiap baris detail wajib dipilih.',
            'details.*.jam_mulai.required' => 'Jam mulai pada setiap baris detail wajib diisi.',
            'details.*.jam_mulai.date_format' => 'Format jam mulai pada baris detail tidak sesuai.',
            'details.*.jam_selesai.required' => 'Jam selesai pada setiap baris detail wajib diisi.',
            'details.*.jam_selesai.date_format' => 'Format jam selesai pada baris detail tidak sesuai.',
            'details.*.jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ], [
            'tgl_dibutuhkan' => 'Tanggal dibutuhkan',
            'id_divisi' => 'Divisi',
            'jenis_lembur' => 'Jenis lembur',
            'uraian_lembur' => 'Uraian lembur',
            'details' => 'Daftar pegawai lembur',
            'details.*.id_pegawai' => 'Pegawai',
            'details.*.jam_mulai' => 'Jam mulai',
            'details.*.jam_selesai' => 'Jam selesai',
        ]);

        try {
            $userCreate = Auth::check()
                ? (Auth::user()->username ?? Auth::user()->name ?? Auth::user()->email ?? 'LATIHAN')
                : 'LATIHAN';
            $userCreate = mb_substr((string) $userCreate, 0, 50);

            $jumlahPegawai = count($validated['details']);

            $this->oracle()->transaction(function ($conn) use ($validated, $userCreate) {
                $seqRow = $conn->selectOne('SELECT SEQ_LEMBUR_M.NEXTVAL AS next_id FROM DUAL');
                $idTransaksi = (int) $seqRow->next_id;

                $conn->insert("
                    INSERT INTO LEMBUR_M (
                        ID_TRANSAKSI,
                        ID_DIVISI,
                        TGL_DIBUTUHKAN,
                        JENIS_LEMBUR,
                        URAIAN_LEMBUR,
                        TGL_INSERT,
                        USER_CREATE
                    ) VALUES (
                        ?,
                        ?,
                        TO_DATE(?, 'YYYY-MM-DD'),
                        ?,
                        ?,
                        SYSDATE,
                        ?
                    )
                ", [
                    $idTransaksi,
                    (int) $validated['id_divisi'],
                    $validated['tgl_dibutuhkan'],
                    $validated['jenis_lembur'],
                    trim($validated['uraian_lembur']),
                    $userCreate,
                ]);

                foreach ($validated['details'] as $detail) {
                    $conn->insert("
                        INSERT INTO LEMBUR_D (
                            ID_TRANSAKSI,
                            ID_DETAIL,
                            TGL_DIBUTUHKAN,
                            ID_PEGAWAI,
                            JAM_MULAI,
                            JAM_SELESAI,
                            TGL_INSERT
                        ) VALUES (
                            ?,
                            SEQ_LEMBUR_D.NEXTVAL,
                            TO_DATE(?, 'YYYY-MM-DD'),
                            ?,
                            TO_DATE(?, 'YYYY-MM-DD HH24:MI'),
                            TO_DATE(?, 'YYYY-MM-DD HH24:MI'),
                            SYSDATE
                        )
                    ", [
                        $idTransaksi,
                        $validated['tgl_dibutuhkan'],
                        (int) $detail['id_pegawai'],
                        $detail['jam_mulai'],
                        $detail['jam_selesai'],
                    ]);
                }
            });

            return redirect()
                ->route('lembur.master_detail.index')
                ->with('success', "Pengajuan lembur master-detail berhasil disimpan ({$jumlahPegawai} pegawai).");
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan pengajuan lembur master-detail', [
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan pengajuan lembur master-detail: ' . $e->getMessage());
        }
    }
}
