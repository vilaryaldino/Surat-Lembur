<?php

namespace Tests\Feature;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

class LemburSingleTest extends TestCase
{
    public function test_index_renders_form_and_history_from_oracle_connection(): void
    {
        $oracle = Mockery::mock(ConnectionInterface::class);
        $oracle->shouldReceive('select')
            ->once()
            ->with(Mockery::on(fn (string $sql) => str_contains($sql, 'FROM M_DIVISI')))
            ->andReturn([
                (object) ['id_divisi' => 10, 'nama_divisi' => 'IT & Sistem'],
            ]);

        $oracle->shouldReceive('select')
            ->once()
            ->with(Mockery::on(fn (string $sql) => str_contains($sql, 'WHERE ROWNUM <= 15')))
            ->andReturn([
                (object) [
                    'id_transaksi' => 101,
                    'id_divisi' => 10,
                    'nama_divisi' => 'IT & Sistem',
                    'id_pegawai' => 1001,
                    'nama_pegawai' => 'Budi Santoso',
                    'jabatan' => 'Staff IT',
                    'tgl_dibutuhkan' => '2026-12-16',
                    'tgl_dibutuhkan_fmt' => '16/12/2026',
                    'jenis_lembur' => '1',
                    'uraian_lembur' => 'Maintenance server produksi',
                    'jam_mulai' => '16/12/2026 17:00',
                    'jam_selesai' => '16/12/2026 20:00',
                    'tgl_insert' => '16/12/2026 10:15',
                    'user_create' => 'LATIHAN',
                ],
            ]);

        DB::shouldReceive('connection')
            ->with('oracle')
            ->andReturn($oracle);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Pengajuan Surat Lembur');
        $response->assertSee('IT &amp; Sistem', false);
        $response->assertSee('Budi Santoso');
        $response->assertSee('Maintenance server produksi');
        $response->assertSee('Hari Kerja');
    }

    public function test_api_pegawai_by_divisi_returns_filtered_json(): void
    {
        $oracle = Mockery::mock(ConnectionInterface::class);
        $oracle->shouldReceive('select')
            ->once()
            ->with(
                Mockery::on(fn (string $sql) => str_contains($sql, 'FROM MST_PEGAWAI') && str_contains($sql, 'WHERE p.ID_DIVISI = ?')),
                [10]
            )
            ->andReturn([
                (object) [
                    'nik_id' => 1001,
                    'nama_pegawai' => 'Budi Santoso',
                    'id_divisi' => 10,
                    'id_jabatan' => 5,
                    'jabatan' => 'Staff IT',
                ],
            ]);

        DB::shouldReceive('connection')
            ->with('oracle')
            ->andReturn($oracle);

        $response = $this->getJson('/api/pegawai-by-divisi/10');

        $response->assertStatus(200)
            ->assertJsonFragment([
                'nik_id' => 1001,
                'nama_pegawai' => 'Budi Santoso',
                'jabatan' => 'Staff IT',
            ]);
    }

    public function test_store_validates_uraian_max_100_and_jam_selesai_after_jam_mulai(): void
    {
        $response = $this->from('/')->post('/lembur-single', [
            'tgl_dibutuhkan' => '2026-12-16',
            'id_divisi' => 10,
            'id_pegawai' => 1001,
            'jenis_lembur' => '1',
            'uraian_lembur' => str_repeat('a', 101),
            'jam_mulai' => '2026-12-16 20:00',
            'jam_selesai' => '2026-12-16 17:00',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors([
            'uraian_lembur' => 'Uraian lembur maksimal 100 karakter.',
            'jam_selesai' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);
    }

    public function test_store_inserts_into_oracle_with_sequence_and_redirects_with_success(): void
    {
        $oracle = Mockery::mock(ConnectionInterface::class);
        $oracle->shouldReceive('insert')
            ->once()
            ->with(
                Mockery::on(fn (string $sql) => str_contains($sql, 'SEQ_LEMBUR_PEGAWAI.NEXTVAL')
                    && str_contains($sql, "TO_DATE(?, 'YYYY-MM-DD')")
                    && str_contains($sql, "TO_DATE(?, 'YYYY-MM-DD HH24:MI')")
                    && str_contains($sql, 'SYSDATE')),
                [
                    10,
                    '2026-12-16',
                    '1',
                    'Deploy aplikasi lembur',
                    1001,
                    '2026-12-16 17:00',
                    '2026-12-16 20:00',
                    'LATIHAN',
                ]
            )
            ->andReturn(true);

        DB::shouldReceive('connection')
            ->with('oracle')
            ->andReturn($oracle);

        $response = $this->post('/lembur-single', [
            'tgl_dibutuhkan' => '2026-12-16',
            'id_divisi' => 10,
            'id_pegawai' => 1001,
            'jenis_lembur' => '1',
            'uraian_lembur' => 'Deploy aplikasi lembur',
            'jam_mulai' => '2026-12-16 17:00',
            'jam_selesai' => '2026-12-16 20:00',
        ]);

        $response->assertRedirect(route('lembur.single.index'));
        $response->assertSessionHas('success');
    }

    public function test_store_handles_database_exception_with_error_flash_and_old_input(): void
    {
        $oracle = Mockery::mock(ConnectionInterface::class);
        $oracle->shouldReceive('insert')
            ->once()
            ->andThrow(new \RuntimeException('ORA-00001: unique constraint violated'));

        DB::shouldReceive('connection')
            ->with('oracle')
            ->andReturn($oracle);

        $response = $this->from('/')->post('/lembur-single', [
            'tgl_dibutuhkan' => '2026-12-16',
            'id_divisi' => 10,
            'id_pegawai' => 1001,
            'jenis_lembur' => '2',
            'uraian_lembur' => 'Backup database akhir tahun',
            'jam_mulai' => '2026-12-16 09:00',
            'jam_selesai' => '2026-12-16 15:00',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('error');
        $response->assertSessionHasInput('id_pegawai', 1001);
        $response->assertSessionHasInput('uraian_lembur', 'Backup database akhir tahun');
    }

    public function test_uses_relative_api_url_and_trusts_cloudflare_https_proxy_headers(): void
    {
        $oracle = Mockery::mock(ConnectionInterface::class);
        $oracle->shouldReceive('select')->twice()->andReturn([]);

        DB::shouldReceive('connection')
            ->with('oracle')
            ->andReturn($oracle);

        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'lembur.example.com',
            'X-Forwarded-Port' => '443',
        ])->get('/');

        $response->assertStatus(200);
        $response->assertSee(json_encode('/api/pegawai-by-divisi/__ID_DIVISI__'), false);
        $response->assertSee('action="https://lembur.example.com/lembur-single"', false);
        $response->assertDontSee('http://lembur.example.com', false);
    }
}
