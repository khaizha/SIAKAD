<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Kurikulum;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaKrsTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_dan_bukan_mahasiswa_tidak_bisa_membuka_halaman_krs(): void
    {
        $this->get(route('mahasiswa.krs.index'))
            ->assertRedirect(route('login'));

        $dosen = User::factory()->create(['role' => 'dosen']);

        $this->actingAs($dosen)
            ->get(route('mahasiswa.krs.index'))
            ->assertForbidden();
    }

    public function test_halaman_krs_hanya_menampilkan_jadwal_kurikulum_aktif_sesuai_prodi(): void
    {
        $data = $this->siapkanDataDasar();

        $kurikulumNonaktif = Kurikulum::query()->create([
            'kode_kurikulum' => 'KUR-IF-2018',
            'nama_kurikulum' => 'Kurikulum Lama',
            'tahun_mulai' => 2018,
            'is_aktif' => false,
        ]);

        MataKuliah::query()->create([
            'kode_mk' => 'IF199',
            'kurikulum_id' => $kurikulumNonaktif->id,
            'nama_mk' => 'MK Kurikulum Lama',
            'sks' => 3,
            'semester' => 3,
            'program_studi' => 'Informatika',
            'kategori' => 'Wajib',
        ]);

        Jadwal::query()->create([
            'kode_mk' => 'IF199',
            'nidn' => $data['dosen']->nidn,
            'kelas_id' => $data['kelas']->id,
            'hari' => 'Jumat',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'R.201',
            'tahun_ajaran' => '2026/2027',
        ]);

        MataKuliah::query()->create([
            'kode_mk' => 'SI301',
            'kurikulum_id' => $data['kurikulum']->id,
            'nama_mk' => 'Sistem Informasi Manajemen',
            'sks' => 3,
            'semester' => 3,
            'program_studi' => 'Sistem Informasi',
            'kategori' => 'Wajib',
        ]);

        Jadwal::query()->create([
            'kode_mk' => 'SI301',
            'nidn' => $data['dosen']->nidn,
            'kelas_id' => $data['kelas']->id,
            'hari' => 'Jumat',
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '15:00:00',
            'ruangan' => 'R.202',
            'tahun_ajaran' => '2026/2027',
        ]);

        $this->actingAs($data['user'])
            ->get(route('mahasiswa.krs.index'))
            ->assertOk()
            ->assertSee('Pemrograman Berorientasi Objek')
            ->assertSee('Jaringan Komputer')
            ->assertDontSee('MK Kurikulum Lama')
            ->assertDontSee('Sistem Informasi Manajemen');
    }

    public function test_mahasiswa_bisa_tambah_dan_hapus_mata_kuliah_dengan_update_total_sks(): void
    {
        $data = $this->siapkanDataDasar(jatahSks: 6);

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.items.store'), [
                'jadwal_id' => $data['jadwal1']->id,
            ])
            ->assertRedirect(route('mahasiswa.krs.index'))
            ->assertSessionHasNoErrors();

        $krs = Krs::query()->where('nim', $data['mahasiswa']->nim)->first();
        $this->assertNotNull($krs);
        $this->assertSame('draft', $krs->status);
        $this->assertSame(3, (int) $krs->total_sks);
        $this->assertDatabaseHas('krs_details', [
            'krs_id' => $krs->id,
            'jadwal_id' => $data['jadwal1']->id,
            'kode_mk' => 'IF301',
        ]);

        $detail = KrsDetail::query()->where('krs_id', $krs->id)->firstOrFail();

        $this->actingAs($data['user'])
            ->delete(route('mahasiswa.krs.items.destroy', $detail))
            ->assertRedirect(route('mahasiswa.krs.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('krs_details', ['id' => $detail->id]);
        $this->assertSame(0, (int) $krs->fresh()->total_sks);
    }

    public function test_validasi_menolak_penambahan_jika_melebihi_batas_maksimal_sks(): void
    {
        $data = $this->siapkanDataDasar(jatahSks: 5);

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.items.store'), [
                'jadwal_id' => $data['jadwal1']->id,
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.items.store'), [
                'jadwal_id' => $data['jadwal2']->id,
            ])
            ->assertSessionHasErrors('krs');

        $krs = Krs::query()->where('nim', $data['mahasiswa']->nim)->firstOrFail();
        $this->assertSame(3, (int) $krs->total_sks);
        $this->assertCount(1, $krs->details);
    }

    public function test_validasi_menolak_mata_kuliah_ganda_dan_jadwal_bentrok(): void
    {
        $data = $this->siapkanDataDasar();

        $kelasLain = Kelas::query()->create([
            'kode_kelas' => 'IF-25B',
            'nama_kelas' => 'IF 2025 B',
            'program_studi' => 'Informatika',
            'angkatan' => 2025,
            'kapasitas' => 40,
        ]);

        $jadwalGanda = Jadwal::query()->create([
            'kode_mk' => 'IF301',
            'nidn' => $data['dosen']->nidn,
            'kelas_id' => $kelasLain->id,
            'hari' => 'Rabu',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:30:00',
            'ruangan' => 'R.102',
            'tahun_ajaran' => '2026/2027',
        ]);

        $mkBentrok = MataKuliah::query()->create([
            'kode_mk' => 'IF303',
            'kurikulum_id' => $data['kurikulum']->id,
            'nama_mk' => 'Sistem Operasi',
            'sks' => 3,
            'semester' => 3,
            'program_studi' => 'Informatika',
            'kategori' => 'Wajib',
        ]);

        $jadwalBentrok = Jadwal::query()->create([
            'kode_mk' => $mkBentrok->kode_mk,
            'nidn' => $data['dosen']->nidn,
            'kelas_id' => $data['kelas']->id,
            'hari' => 'Senin',
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:30:00',
            'ruangan' => 'R.103',
            'tahun_ajaran' => '2026/2027',
        ]);

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.items.store'), [
                'jadwal_id' => $data['jadwal1']->id,
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.items.store'), [
                'jadwal_id' => $jadwalGanda->id,
            ])
            ->assertSessionHasErrors('krs');

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.items.store'), [
                'jadwal_id' => $jadwalBentrok->id,
            ])
            ->assertSessionHasErrors('krs');
    }

    public function test_pengajuan_krs_mengubah_status_menjadi_menunggu_dan_mengunci_perubahan(): void
    {
        $data = $this->siapkanDataDasar();

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.items.store'), [
                'jadwal_ids' => [$data['jadwal1']->id, $data['jadwal2']->id],
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.submit'))
            ->assertRedirect(route('mahasiswa.krs.index'))
            ->assertSessionHasNoErrors();

        $krs = Krs::query()->where('nim', $data['mahasiswa']->nim)->firstOrFail();
        $this->assertSame('menunggu', $krs->status);

        $this->actingAs($data['user'])
            ->get(route('mahasiswa.krs.index'))
            ->assertOk()
            ->assertSee('Pending / Menunggu Persetujuan')
            ->assertSee('Batalkan Pengajuan');

        $detail = $krs->details()->firstOrFail();

        $this->actingAs($data['user'])
            ->delete(route('mahasiswa.krs.items.destroy', $detail))
            ->assertSessionHasErrors('krs');

        $krs->update([
            'status' => 'disetujui',
            'verified_at' => now(),
        ]);

        $this->actingAs($data['user'])
            ->get(route('mahasiswa.krs.index'))
            ->assertOk()
            ->assertSee('Status KRS: Disetujui')
            ->assertSee('KRS Terkunci')
            ->assertSee('Terkunci')
            ->assertDontSee('Tambah Mata Kuliah Terpilih')
            ->assertDontSee('>Hapus<', false)
            ->assertDontSee('Batalkan Pengajuan');

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.items.store'), [
                'jadwal_id' => $data['jadwal1']->id,
            ])
            ->assertSessionHasErrors('krs');

        $this->actingAs($data['user'])
            ->delete(route('mahasiswa.krs.items.destroy', $detail))
            ->assertSessionHasErrors('krs');

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.cancel'))
            ->assertSessionHasErrors('krs');
    }

    public function test_mahasiswa_bisa_membatalkan_pengajuan_krs_saat_menunggu(): void
    {
        $data = $this->siapkanDataDasar();

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.items.store'), [
                'jadwal_ids' => [$data['jadwal1']->id, $data['jadwal2']->id],
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.submit'))
            ->assertSessionHasNoErrors();

        $this->actingAs($data['user'])
            ->post(route('mahasiswa.krs.cancel'))
            ->assertRedirect(route('mahasiswa.krs.index'))
            ->assertSessionHasNoErrors();

        $krs = Krs::query()->where('nim', $data['mahasiswa']->nim)->firstOrFail();
        $this->assertSame('draft', $krs->status);

        $detail = $krs->details()->firstOrFail();

        $this->actingAs($data['user'])
            ->delete(route('mahasiswa.krs.items.destroy', $detail))
            ->assertRedirect(route('mahasiswa.krs.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame(3, (int) $krs->fresh()->total_sks);
    }

    public function test_mahasiswa_tidak_bisa_menghapus_item_krs_milik_mahasiswa_lain(): void
    {
        $data = $this->siapkanDataDasar();

        $userLain = User::factory()->create(['role' => 'mahasiswa']);
        $mahasiswaLain = Mahasiswa::query()->create([
            'nim' => '412250099',
            'user_id' => $userLain->id,
            'nama' => 'Mahasiswa Lain',
            'jenis_kelamin' => 'P',
            'program_studi' => 'Informatika',
            'angkatan' => 2025,
            'semester_aktif' => 3,
            'jatah_sks' => 24,
            'status_akademik' => 'Aktif',
        ]);

        $krsLain = Krs::query()->create([
            'nim' => $mahasiswaLain->nim,
            'semester' => 3,
            'tahun_ajaran' => '2026/2027',
            'total_sks' => 3,
            'status' => 'draft',
        ]);

        $detailLain = KrsDetail::query()->create([
            'krs_id' => $krsLain->id,
            'jadwal_id' => $data['jadwal1']->id,
            'kode_mk' => 'IF301',
        ]);

        $this->actingAs($data['user'])
            ->delete(route('mahasiswa.krs.items.destroy', $detailLain))
            ->assertForbidden();
    }

    /**
     * @return array{
     *     user: User,
     *     dosen: Dosen,
     *     kurikulum: Kurikulum,
     *     kelas: Kelas,
     *     mahasiswa: Mahasiswa,
     *     jadwal1: Jadwal,
     *     jadwal2: Jadwal
     * }
     */
    private function siapkanDataDasar(int $jatahSks = 24): array
    {
        $user = User::factory()->create([
            'username' => '412250005',
            'name' => 'Fajar Nugraha',
            'role' => 'mahasiswa',
        ]);

        $dosenUser = User::factory()->create(['role' => 'dosen']);

        $dosen = Dosen::query()->create([
            'nidn' => '0412038801',
            'user_id' => $dosenUser->id,
            'nama' => 'Dr. Ahmad Fauzi, M.T.',
            'email' => 'ahmad.fauzi@siakad.test',
            'jabatan' => 'Lektor Kepala',
            'program_studi' => 'Informatika',
            'is_wali' => true,
        ]);

        $kurikulum = Kurikulum::query()->create([
            'kode_kurikulum' => 'KUR-IF-2022',
            'nama_kurikulum' => 'Kurikulum Informatika 2022',
            'tahun_mulai' => 2022,
            'is_aktif' => true,
        ]);

        $kelas = Kelas::query()->create([
            'kode_kelas' => 'IF-25A',
            'nama_kelas' => 'Informatika 2025 A',
            'program_studi' => 'Informatika',
            'angkatan' => 2025,
            'kapasitas' => 40,
        ]);

        $mahasiswa = Mahasiswa::query()->create([
            'nim' => '412250005',
            'user_id' => $user->id,
            'dosen_wali_nidn' => $dosen->nidn,
            'kelas_id' => $kelas->id,
            'kurikulum_id' => $kurikulum->id,
            'nama' => 'Fajar Nugraha',
            'jenis_kelamin' => 'L',
            'program_studi' => 'Informatika',
            'angkatan' => 2025,
            'semester_aktif' => 3,
            'jatah_sks' => $jatahSks,
            'status_akademik' => 'Aktif',
        ]);

        $mk1 = MataKuliah::query()->create([
            'kode_mk' => 'IF301',
            'kurikulum_id' => $kurikulum->id,
            'nama_mk' => 'Pemrograman Berorientasi Objek',
            'sks' => 3,
            'semester' => 3,
            'program_studi' => 'Informatika',
            'kategori' => 'Wajib',
        ]);

        $mk2 = MataKuliah::query()->create([
            'kode_mk' => 'IF302',
            'kurikulum_id' => $kurikulum->id,
            'nama_mk' => 'Jaringan Komputer',
            'sks' => 3,
            'semester' => 3,
            'program_studi' => 'Informatika',
            'kategori' => 'Wajib',
        ]);

        $jadwal1 = Jadwal::query()->create([
            'kode_mk' => $mk1->kode_mk,
            'nidn' => $dosen->nidn,
            'kelas_id' => $kelas->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:30:00',
            'ruangan' => 'R.101',
            'tahun_ajaran' => '2026/2027',
        ]);

        $jadwal2 = Jadwal::query()->create([
            'kode_mk' => $mk2->kode_mk,
            'nidn' => $dosen->nidn,
            'kelas_id' => $kelas->id,
            'hari' => 'Selasa',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:30:00',
            'ruangan' => 'R.101',
            'tahun_ajaran' => '2026/2027',
        ]);

        return compact('user', 'dosen', 'kurikulum', 'kelas', 'mahasiswa', 'jadwal1', 'jadwal2');
    }
}
