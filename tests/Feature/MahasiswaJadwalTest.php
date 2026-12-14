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

class MahasiswaJadwalTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_dan_bukan_mahasiswa_tidak_bisa_membuka_halaman_jadwal(): void
    {
        $this->get(route('mahasiswa.jadwal.index'))
            ->assertRedirect(route('login'));

        $dosen = User::factory()->create(['role' => 'dosen']);

        $this->actingAs($dosen)
            ->get(route('mahasiswa.jadwal.index'))
            ->assertForbidden();
    }

    public function test_jadwal_menampilkan_matkul_dari_krs_yang_sudah_disetujui_dosen(): void
    {
        $data = $this->siapkanDataDasar();

        $krsLalu = Krs::query()->create([
            'nim' => $data['mahasiswa']->nim,
            'semester' => 2,
            'tahun_ajaran' => '2025/2026',
            'total_sks' => 3,
            'status' => 'disetujui',
            'verified_at' => now(),
        ]);

        KrsDetail::query()->create([
            'krs_id' => $krsLalu->id,
            'jadwal_id' => $data['jadwalSemesterLalu']->id,
            'kode_mk' => $data['jadwalSemesterLalu']->kode_mk,
        ]);

        $krsDisetujui = Krs::query()->create([
            'nim' => $data['mahasiswa']->nim,
            'semester' => 3,
            'tahun_ajaran' => '2026/2027',
            'total_sks' => 6,
            'status' => 'disetujui',
            'verified_at' => now(),
        ]);

        KrsDetail::query()->create([
            'krs_id' => $krsDisetujui->id,
            'jadwal_id' => $data['jadwal1']->id,
            'kode_mk' => $data['jadwal1']->kode_mk,
        ]);

        KrsDetail::query()->create([
            'krs_id' => $krsDisetujui->id,
            'jadwal_id' => $data['jadwal2']->id,
            'kode_mk' => $data['jadwal2']->kode_mk,
        ]);

        $this->actingAs($data['user'])
            ->get(route('mahasiswa.jadwal.index'))
            ->assertOk()
            ->assertSee('Jadwal Kuliah Mingguan')
            ->assertSee('Pemrograman Berorientasi Objek')
            ->assertSee('Jaringan Komputer')
            ->assertSee('08:00')
            ->assertSee('R.101')
            ->assertSee('IF-25A')
            ->assertSee('Dr. Ahmad Fauzi, M.T.')
            ->assertSee('6 SKS')
            ->assertDontSee('Basis Data');
    }

    public function test_jadwal_tidak_ditampilkan_jika_krs_masih_pending_draft_atau_ditolak(): void
    {
        $data = $this->siapkanDataDasar();

        foreach (['draft', 'menunggu', 'ditolak'] as $status) {
            $krs = Krs::query()->create([
                'nim' => $data['mahasiswa']->nim,
                'semester' => 3,
                'tahun_ajaran' => '2026/2027',
                'total_sks' => 3,
                'status' => $status,
            ]);

            KrsDetail::query()->create([
                'krs_id' => $krs->id,
                'jadwal_id' => $data['jadwal1']->id,
                'kode_mk' => $data['jadwal1']->kode_mk,
            ]);

            $this->actingAs($data['user'])
                ->get(route('mahasiswa.jadwal.index'))
                ->assertOk()
                ->assertSee('Jadwal Kuliah Belum Tersedia')
                ->assertDontSee('Pemrograman Berorientasi Objek');

            $krs->delete();
        }
    }

    /**
     * @return array{
     *     user: User,
     *     mahasiswa: Mahasiswa,
     *     jadwal1: Jadwal,
     *     jadwal2: Jadwal,
     *     jadwalSemesterLalu: Jadwal
     * }
     */
    private function siapkanDataDasar(): array
    {
        $user = User::factory()->create([
            'username' => '412250003',
            'name' => 'Dimas Aditya',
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
            'nim' => '412250003',
            'user_id' => $user->id,
            'dosen_wali_nidn' => $dosen->nidn,
            'kelas_id' => $kelas->id,
            'kurikulum_id' => $kurikulum->id,
            'nama' => 'Dimas Aditya',
            'jenis_kelamin' => 'L',
            'program_studi' => 'Informatika',
            'angkatan' => 2025,
            'semester_aktif' => 3,
            'jatah_sks' => 24,
            'status_akademik' => 'Aktif',
        ]);

        $mkLalu = MataKuliah::query()->create([
            'kode_mk' => 'IF202',
            'kurikulum_id' => $kurikulum->id,
            'nama_mk' => 'Basis Data',
            'sks' => 3,
            'semester' => 2,
            'program_studi' => 'Informatika',
            'kategori' => 'Wajib',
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

        $jadwalSemesterLalu = Jadwal::query()->create([
            'kode_mk' => $mkLalu->kode_mk,
            'nidn' => $dosen->nidn,
            'kelas_id' => $kelas->id,
            'hari' => 'Selasa',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:30:00',
            'ruangan' => 'R.101',
            'tahun_ajaran' => '2025/2026',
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
            'hari' => 'Rabu',
            'jam_mulai' => '10:30:00',
            'jam_selesai' => '13:00:00',
            'ruangan' => 'R.102',
            'tahun_ajaran' => '2026/2027',
        ]);

        return compact('user', 'mahasiswa', 'jadwal1', 'jadwal2', 'jadwalSemesterLalu');
    }
}
