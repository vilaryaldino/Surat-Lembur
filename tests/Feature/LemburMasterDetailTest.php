<?php

namespace Tests\Feature;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

class LemburMasterDetailTest extends TestCase
{
    public function test_master_detail_index_renders_menu_form_and_history(): void
    {
        $oracle = Mockery::mock(ConnectionInterface::class);
        $oracle->shouldReceive('select')
            ->once()
            ->with(Mockery::on(fn (string $sql) => str_contains($sql, 'FROM M_DIVISI')))
            ->andReturn([
                (object) ['id_divisi' => 3, 'nama_divisi' => 'ENGINEERING'],
            ]);

        $oracle->shouldReceive('select')
            ->once()
            ->with(Mockery::on(fn (string $sql) => str_contains($sql, 'FROM LEMBUR_M m') && str_contains($sql, 'WHERE ROWNUM <= 15')))
            ->andReturn([
                (object) [
                    'id_transaksi' => 50,
                    'id_divisi' => 3,
                    'nama_divisi' => 'ENGINEERING',
                    'tgl_dibutuhkan' => '2026-12-16',
                    'tgl_dibutuhkan_fmt' => '16/12/2026',
                    'jenis_lembur' => '2',
                    'uraian_lembur' => 'Overhaul mesin lini 2',
                    'tgl_insert' => '16/12/2026 11:30',
                    'user_create' => 'LATIHAN',
                ],
            ]);

        $oracle->shouldReceive('select')
            ->once()
            ->with(
                Mockery::on(fn (string $sql) => str_contains($sql, 'FROM LEMBUR_D ld') && str_contains($sql, 'WHERE ld.ID_TRANSAKSI IN (?)')),
                [50]
            )
            ->andReturn([
                (object) [
                    'id_transaksi' => 50,
                    'id_detail' => 201,
                    'tgl_dibutuhkan_fmt' => '16/12/2026',
                    'id_pegawai' => 8,
                    'nama_pegawai' => 'Handika',
                    'jabatan' => 'Staff Non Shift',
                    'jam_mulai' => '16/12/2026 08:00',
                    'jam_selesai' => '16/12/2026 14:00',
                ],
            ]);

        DB::shouldReceive('connection')
            ->with('oracle')
            ->andReturn($oracle);

        $response = $this->get('/lembur-master-detail');

        $response->assertStatus(200);
        $response->assertSee('Konsep 1: Single Data');
        $response->assertSee('Konsep 2: Master-Detail');
        $response->assertSee('ENGINEERING');
        $response->assertSee('Overhaul mesin lini 2');
        $response->assertSee('Handika');
        $response->assertSee('Hari Libur');
    }

    public function test_master_detail_store_validates_details_and_jam_selesai(): void
    {
        $response = $this->from('/lembur-master-detail')->post('/lembur-master-detail', [
            'tgl_dibutuhkan' => '2026-12-16',
            'id_divisi' => 3,
            'jenis_lembur' => '1',
            'uraian_lembur' => str_repeat('x', 101),
            'details' => [
                [
                    'id_pegawai' => 8,
                    'jam_mulai' => '2026-12-16 20:00',
                    'jam_selesai' => '2026-12-16 17:00',
                ],
            ],
        ]);

        $response->assertRedirect('/lembur-master-detail');
        $response->assertSessionHasErrors([
            'uraian_lembur' => 'Uraian lembur maksimal 100 karakter.',
            'details.0.jam_selesai' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);
    }

    public function test_master_detail_store_inserts_master_and_multiple_details_in_transaction(): void
    {
        $oracle = Mockery::mock(ConnectionInterface::class);

        $oracle->shouldReceive('transaction')
            ->once()
            ->andReturnUsing(function (\Closure $callback) use ($oracle) {
                return $callback($oracle);
            });

        $oracle->shouldReceive('selectOne')
            ->once()
            ->with('SELECT SEQ_LEMBUR_M.NEXTVAL AS next_id FROM DUAL')
            ->andReturn((object) ['next_id' => 77]);

        $oracle->shouldReceive('insert')
            ->once()
            ->with(
                Mockery::on(fn (string $sql) => str_contains($sql, 'INSERT INTO LEMBUR_M')),
                [
                    77,
                    3,
                    '2026-12-16',
                    '1',
                    'Maintenance mesin CNC',
                    'LATIHAN',
                ]
            )
            ->andReturn(true);

        $oracle->shouldReceive('insert')
            ->once()
            ->with(
                Mockery::on(fn (string $sql) => str_contains($sql, 'INSERT INTO LEMBUR_D') && str_contains($sql, 'SEQ_LEMBUR_D.NEXTVAL')),
                [
                    77,
                    '2026-12-16',
                    8,
                    '2026-12-16 17:00',
                    '2026-12-16 20:00',
                ]
            )
            ->andReturn(true);

        $oracle->shouldReceive('insert')
            ->once()
            ->with(
                Mockery::on(fn (string $sql) => str_contains($sql, 'INSERT INTO LEMBUR_D') && str_contains($sql, 'SEQ_LEMBUR_D.NEXTVAL')),
                [
                    77,
                    '2026-12-16',
                    10,
                    '2026-12-16 17:30',
                    '2026-12-16 21:00',
                ]
            )
            ->andReturn(true);

        DB::shouldReceive('connection')
            ->with('oracle')
            ->andReturn($oracle);

        $response = $this->post('/lembur-master-detail', [
            'tgl_dibutuhkan' => '2026-12-16',
            'id_divisi' => 3,
            'jenis_lembur' => '1',
            'uraian_lembur' => 'Maintenance mesin CNC',
            'details' => [
                [
                    'id_pegawai' => 8,
                    'jam_mulai' => '2026-12-16 17:00',
                    'jam_selesai' => '2026-12-16 20:00',
                ],
                [
                    'id_pegawai' => 10,
                    'jam_mulai' => '2026-12-16 17:30',
                    'jam_selesai' => '2026-12-16 21:00',
                ],
            ],
        ]);

        $response->assertRedirect(route('lembur.master_detail.index'));
        $response->assertSessionHas('success');
    }

    public function test_master_detail_store_handles_exception_with_error_flash_and_old_input(): void
    {
        $oracle = Mockery::mock(ConnectionInterface::class);
        $oracle->shouldReceive('transaction')
            ->once()
            ->andThrow(new \RuntimeException('ORA-02291: integrity constraint violated'));

        DB::shouldReceive('connection')
            ->with('oracle')
            ->andReturn($oracle);

        $response = $this->from('/lembur-master-detail')->post('/lembur-master-detail', [
            'tgl_dibutuhkan' => '2026-12-16',
            'id_divisi' => 3,
            'jenis_lembur' => '2',
            'uraian_lembur' => 'Stock opname gudang',
            'details' => [
                [
                    'id_pegawai' => 8,
                    'jam_mulai' => '2026-12-16 09:00',
                    'jam_selesai' => '2026-12-16 15:00',
                ],
            ],
        ]);

        $response->assertRedirect('/lembur-master-detail');
        $response->assertSessionHas('error');
        $response->assertSessionHasInput('uraian_lembur', 'Stock opname gudang');
    }
}
