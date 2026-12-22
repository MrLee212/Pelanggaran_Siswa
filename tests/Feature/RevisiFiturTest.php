<?php

namespace Tests\Feature;

use App\Models\JenisPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RevisiFiturTest extends TestCase
{
    use RefreshDatabase;

    public function test_siswa_requires_valid_no_ortu_on_create_and_update(): void
    {
        $response = $this->post(route('siswa.store'), [
            'nis'   => '1001',
            'nama'  => 'Budi Santoso',
            'kelas' => 'X RPL 1',
        ]);
        $response->assertSessionHasErrors('no_ortu');

        $invalidResponse = $this->post(route('siswa.store'), [
            'nis'     => '1001',
            'nama'    => 'Budi Santoso',
            'kelas'   => 'X RPL 1',
            'no_ortu' => 'abc-invalid',
        ]);
        $invalidResponse->assertSessionHasErrors('no_ortu');

        $createResponse = $this->post(route('siswa.store'), [
            'nis'     => '1001',
            'nama'    => 'Budi Santoso',
            'kelas'   => 'X RPL 1',
            'no_ortu' => '081234567890',
        ]);
        $createResponse->assertRedirect(route('siswa.index'));

        $siswa = Siswa::first();
        $this->assertSame('081234567890', $siswa->no_ortu);

        $this->get(route('siswa.index'))
            ->assertOk()
            ->assertSee('081234567890');

        $this->get(route('siswa.show', $siswa))
            ->assertOk()
            ->assertSee('081234567890');

        $updateResponse = $this->put(route('siswa.update', $siswa), [
            'nis'     => '1001',
            'nama'    => 'Budi Santoso',
            'kelas'   => 'X RPL 2',
            'no_ortu' => '+62 812-9999-8888',
        ]);
        $updateResponse->assertRedirect(route('siswa.index'));
        $this->assertSame('+62 812-9999-8888', $siswa->fresh()->no_ortu);
    }

    public function test_jenis_pelanggaran_crud_and_usage_guard(): void
    {
        $this->post(route('jenis-pelanggaran.store'), [
            'nama' => 'Membawa HP saat ujian',
            'poin' => 30,
        ])->assertRedirect(route('jenis-pelanggaran.index'));

        $jenis = JenisPelanggaran::where('nama', 'Membawa HP saat ujian')->first();
        $this->assertNotNull($jenis);
        $this->assertSame(30, $jenis->poin);

        $this->get(route('jenis-pelanggaran.index'))
            ->assertOk()
            ->assertSee('Membawa HP saat ujian')
            ->assertSee('30');

        $this->put(route('jenis-pelanggaran.update', $jenis), [
            'nama' => 'Membawa HP saat ujian',
            'poin' => 35,
        ])->assertRedirect(route('jenis-pelanggaran.index'));
        $this->assertSame(35, $jenis->fresh()->poin);

        $siswa = Siswa::create([
            'nis'     => '2001',
            'nama'    => 'Ani Wijaya',
            'kelas'   => 'XI TKJ 1',
            'no_ortu' => '081111222333',
        ]);

        Pelanggaran::create([
            'siswa_id'             => $siswa->id,
            'jenis_pelanggaran_id' => $jenis->id,
            'poin'                 => $jenis->poin,
            'tanggal'              => '2026-12-08',
        ]);

        $this->delete(route('jenis-pelanggaran.destroy', $jenis))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('jenis_pelanggarans', ['id' => $jenis->id]);

        $unused = JenisPelanggaran::create(['nama' => 'Sementara', 'poin' => 5]);
        $this->delete(route('jenis-pelanggaran.destroy', $unused))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('jenis_pelanggarans', ['id' => $unused->id]);
    }

    public function test_catat_pelanggaran_supports_preset_custom_poin_and_custom_pelanggaran(): void
    {
        $siswa = Siswa::create([
            'nis'     => '3001',
            'nama'    => 'Citra Lestari',
            'kelas'   => 'XII IPA 1',
            'no_ortu' => '081987654321',
        ]);

        $jenis = JenisPelanggaran::create([
            'nama' => 'Terlambat masuk sekolah',
            'poin' => 5,
        ]);

        // 1. Preset with default poin
        $this->post(route('pelanggaran.store'), [
            'siswa_id'             => $siswa->id,
            'jenis_pelanggaran_id' => $jenis->id,
            'tanggal'              => '2026-12-08',
        ])->assertRedirect(route('pelanggaran.index'));

        // 2. Preset with custom overridden poin
        $this->post(route('pelanggaran.store'), [
            'siswa_id'             => $siswa->id,
            'jenis_pelanggaran_id' => $jenis->id,
            'poin'                 => 15,
            'tanggal'              => '2026-12-08',
        ])->assertRedirect(route('pelanggaran.index'));

        // 3. Fully custom pelanggaran & poin (without saving to jenis_pelanggarans)
        $this->post(route('pelanggaran.store'), [
            'siswa_id'             => $siswa->id,
            'jenis_pelanggaran_id' => 'custom',
            'nama_pelanggaran'     => 'Merusak fasilitas lab',
            'poin'                 => 60,
            'tanggal'              => '2026-12-08',
            'keterangan'           => 'Memecahkan monitor',
        ])->assertRedirect(route('pelanggaran.index'));

        $this->assertDatabaseHas('pelanggarans', [
            'siswa_id'             => $siswa->id,
            'jenis_pelanggaran_id' => null,
            'nama_pelanggaran'     => 'Merusak fasilitas lab',
            'poin'                 => 60,
        ]);

        // 4. Custom pelanggaran & poin with simpan_jenis checked
        $this->post(route('pelanggaran.store'), [
            'siswa_id'             => $siswa->id,
            'jenis_pelanggaran_id' => 'custom',
            'nama_pelanggaran'     => 'Coret-coret tembok',
            'poin'                 => 25,
            'simpan_jenis'         => '1',
            'tanggal'              => '2026-12-08',
        ])->assertRedirect(route('pelanggaran.index'));

        $this->assertDatabaseHas('jenis_pelanggarans', [
            'nama' => 'Coret-coret tembok',
            'poin' => 25,
        ]);

        $this->get(route('pelanggaran.index'))
            ->assertOk()
            ->assertSee('Merusak fasilitas lab')
            ->assertSee('Coret-coret tembok');

        $this->get(route('siswa.show', $siswa))
            ->assertOk()
            ->assertSee('Merusak fasilitas lab')
            ->assertSee('105');
    }
}
