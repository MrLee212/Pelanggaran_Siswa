<?php

namespace Tests\Feature;

use App\Models\JenisPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_portal_displays_search_bar_without_teacher_crud_links(): void
    {
        $this->get(route('portal.index'))
            ->assertOk()
            ->assertSee('Cari nama siswa...')
            ->assertDontSee(route('siswa.create'))
            ->assertDontSee(route('pelanggaran.create'));
    }

    public function test_portal_searches_student_by_name_and_shows_read_only_detail(): void
    {
        $siswaA = Siswa::create([
            'nis'     => '4001',
            'nama'    => 'Dina Rahmawati',
            'kelas'   => 'X RPL 1',
            'no_ortu' => '081234000001',
        ]);

        $siswaB = Siswa::create([
            'nis'     => '4002',
            'nama'    => 'Eko Prasetyo',
            'kelas'   => 'X RPL 2',
            'no_ortu' => '081234000002',
        ]);

        $jenis = JenisPelanggaran::create([
            'nama' => 'Terlambat masuk sekolah',
            'poin' => 5,
        ]);

        Pelanggaran::create([
            'siswa_id'             => $siswaA->id,
            'jenis_pelanggaran_id' => $jenis->id,
            'poin'                 => 5,
            'tanggal'              => '2026-12-22',
            'keterangan'           => 'Macet di jalan',
        ]);

        Pelanggaran::create([
            'siswa_id'         => $siswaA->id,
            'nama_pelanggaran' => 'Tidak memakai atribut lengkap',
            'poin'             => 10,
            'tanggal'          => '2026-12-22',
        ]);

        $this->get(route('portal.index', ['q' => 'Dina']))
            ->assertOk()
            ->assertSee('Dina Rahmawati')
            ->assertSee('15')
            ->assertDontSee('Eko Prasetyo');

        $this->get(route('portal.show', $siswaA))
            ->assertOk()
            ->assertSee('Dina Rahmawati')
            ->assertSee('15 Poin')
            ->assertSee('Terlambat masuk sekolah')
            ->assertSee('Tidak memakai atribut lengkap')
            ->assertSee('Macet di jalan')
            ->assertDontSee('Hapus')
            ->assertDontSee('Ubah');
    }
}
