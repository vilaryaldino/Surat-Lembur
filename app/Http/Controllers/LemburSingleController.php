<?php

namespace App\Http\Controllers;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class LemburSingleController extends Controller
{
    /**
     * Ambil koneksi database Oracle.
     */
    private function oracle(): ConnectionInterface
    {
        return DB::connection('oracle');
    }

    /**
     * Tampilkan halaman pengajuan surat lembur (Konsep 1: Single Data)
     * beserta daftar divisi dan 15 riwayat lembur terbaru.
     */
    public function index(): View
    {
        $divisiList = [];
        $riwayatLembur = [];
        $dbError = null;

        try {
            $divisiList = $this->oracle()->select(
                'SELECT ID_DIVISI, NAMA_DIVISI FROM M_DIVISI ORDER BY NAMA_DIVISI ASC'
            );

            $riwayatLembur = $this->oracle()->select("
                SELECT * FROM (
                    SELECT
                        l.ID_TRANSAKSI,
                        l.ID_DIVISI,
                        d.NAMA_DIVISI,
                        l.ID_PEGAWAI,
                        p.NAMA_PEGAWAI,
                        j.JABATAN,
                        TO_CHAR(l.TGL_DIBUTUHKAN, 'YYYY-MM-DD') AS tgl_dibutuhkan,
                        TO_CHAR(l.TGL_DIBUTUHKAN, 'DD/MM/YYYY') AS tgl_dibutuhkan_fmt,
                        l.JENIS_LEMBUR,
                        l.URAIAN_LEMBUR,
                        TO_CHAR(l.JAM_MULAI, 'DD/MM/YYYY HH24:MI') AS jam_mulai,
                        TO_CHAR(l.JAM_SELESAI, 'DD/MM/YYYY HH24:MI') AS jam_selesai,
                        TO_CHAR(l.TGL_INSERT, 'DD/MM/YYYY HH24:MI') AS tgl_insert,
                        l.USER_CREATE
                    FROM DATA_LEMBUR_PEGAWAI l
                    LEFT JOIN M_DIVISI d ON d.ID_DIVISI = l.ID_DIVISI
                    LEFT JOIN MST_PEGAWAI p ON p.NIK_ID = l.ID_PEGAWAI
                    LEFT JOIN MST_JABATAN j ON j.ID_JABATAN = p.ID_JABATAN
                    ORDER BY l.ID_TRANSAKSI DESC
                ) WHERE ROWNUM <= 15
            ");
        } catch (\Throwable $e) {
            Log::error('Gagal memuat data awal LemburSingleController', [
                'error' => $e->getMessage(),
            ]);
            $dbError = 'Koneksi database Oracle bermasalah: ' . $e->getMessage();
        }

        return view('lembur.single', [
            'divisiList' => $divisiList,
            'riwayatLembur' => $riwayatLembur,
            'dbError' => $dbError,
        ]);
    }

    /**
     * Ambil daftar pegawai berdasarkan ID_DIVISI dalam format JSON.
     */
    public function getPegawaiByDivisi(string $id_divisi): JsonResponse
    {
        if (! is_numeric($id_divisi)) {
            return response()->json([
                'message' => 'Parameter ID Divisi tidak valid.',
            ], 422);
        }

        try {
            $pegawaiList = $this->oracle()->select("
                SELECT
                    p.NIK_ID,
                    p.NAMA_PEGAWAI,
                    p.ID_DIVISI,
                    p.ID_JABATAN,
                    j.JABATAN
                FROM MST_PEGAWAI p
                LEFT JOIN MST_JABATAN j ON j.ID_JABATAN = p.ID_JABATAN
                WHERE p.ID_DIVISI = ?
                ORDER BY p.NAMA_PEGAWAI ASC
            ", [(int) $id_divisi]);

            return response()->json($pegawaiList);
        } catch (\Throwable $e) {
            Log::error('Gagal mengambil daftar pegawai by divisi', [
                'id_divisi' => $id_divisi,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal memuat daftar pegawai dari database Oracle.',
            ], 500);
        }
    }

    /**
     * Validasi dan simpan pengajuan surat lembur single ke tabel DATA_LEMBUR_PEGAWAI.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tgl_dibutuhkan' => ['required', 'date_format:Y-m-d'],
            'id_divisi' => ['required', 'integer'],
            'id_pegawai' => ['required', 'integer'],
            'jenis_lembur' => ['required', 'in:1,2'],
            'uraian_lembur' => ['required', 'string', 'max:100'],
            'jam_mulai' => ['required', 'date_format:Y-m-d H:i'],
            'jam_selesai' => ['required', 'date_format:Y-m-d H:i', 'after:jam_mulai'],
        ], [
            'required' => ':attribute wajib diisi.',
            'date_format' => 'Format :attribute tidak sesuai.',
            'integer' => ':attribute harus berupa angka yang valid.',
            'string' => ':attribute harus berupa teks.',
            'in' => 'Pilihan :attribute tidak valid.',
            'uraian_lembur.max' => 'Uraian lembur maksimal 100 karakter.',
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ], [
            'tgl_dibutuhkan' => 'Tanggal dibutuhkan',
            'id_divisi' => 'Divisi',
            'id_pegawai' => 'Pegawai',
            'jenis_lembur' => 'Jenis lembur',
            'uraian_lembur' => 'Uraian lembur',
            'jam_mulai' => 'Jam mulai',
            'jam_selesai' => 'Jam selesai',
        ]);

        try {
            $userCreate = Auth::check()
                ? (Auth::user()->username ?? Auth::user()->name ?? Auth::user()->email ?? 'LATIHAN')
                : 'LATIHAN';
            $userCreate = mb_substr((string) $userCreate, 0, 50);

            $this->oracle()->insert("
                INSERT INTO DATA_LEMBUR_PEGAWAI (
                    ID_TRANSAKSI,
                    ID_DIVISI,
                    TGL_DIBUTUHKAN,
                    JENIS_LEMBUR,
                    URAIAN_LEMBUR,
                    ID_PEGAWAI,
                    JAM_MULAI,
                    JAM_SELESAI,
                    TGL_INSERT,
                    USER_CREATE
                ) VALUES (
                    SEQ_LEMBUR_PEGAWAI.NEXTVAL,
                    ?,
                    TO_DATE(?, 'YYYY-MM-DD'),
                    ?,
                    ?,
                    ?,
                    TO_DATE(?, 'YYYY-MM-DD HH24:MI'),
                    TO_DATE(?, 'YYYY-MM-DD HH24:MI'),
                    SYSDATE,
                    ?
                )
            ", [
                (int) $validated['id_divisi'],
                $validated['tgl_dibutuhkan'],
                $validated['jenis_lembur'],
                trim($validated['uraian_lembur']),
                (int) $validated['id_pegawai'],
                $validated['jam_mulai'],
                $validated['jam_selesai'],
                $userCreate,
            ]);

            return redirect()
                ->route('lembur.single.index')
                ->with('success', 'Pengajuan surat lembur berhasil disimpan.');
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan pengajuan surat lembur', [
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan pengajuan lembur: ' . $e->getMessage());
        }
    }
}
