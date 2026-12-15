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
use App\Models\Nilai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaKhsTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_dan_bukan_mahasiswa_tidak_bisa_membuka_khs_dan_nilai(): void
    {
        $this->get(route('mahasiswa.khs.index'))
            ->assertRedirect(route('login'));

        $this->get(route('mahasiswa.nilai.index'))
            ->assertRedirect(route('login'));

        $dosen = User::factory()->create(['role' => 'dosen']);

        $this->actingAs($dosen)
            ->get(route('mahasiswa.khs.index'))
            ->assertForbidden();

        $this->actingAs($dosen)
            ->get(route('mahasiswa.nilai.index'))
            ->assertForbidden();
    }

    public function test_khs_menampilkan_nilai_huruf_bobot_ips_per_semester_dan_ipk_otomatis(): void
    {
        [$user] = $this->siapkanDataKhsMultiSemester();

        // Semester 1: (3*4.00 + 2*3.00) / 5 = 18 / 5 = 3.60 (5 SKS lulus)
        // Semester 2: (3*3.50 + 3*0.00) / 6 = 10.5 / 6 = 1.75 (MK belum dinilai tidak ikut pembagi, 3 SKS lulus)
        // IPK Kumulatif: (18 + 10.5) / (5 + 6) = 28.5 / 11 = 2.59 (8 SKS lulus / 13 SKS diambil)
        $this->actingAs($user)
            ->get(route('mahasiswa.khs.index'))
            ->assertOk()
            ->assertSee('Kartu Hasil Studi (KHS)')
            ->assertSee('Dr. Ahmad Fauzi, M.T.')
            ->assertSee('IF-25A')
            ->assertSee('Basis Data')
            ->assertSee('Bahasa Inggris')
            ->assertSee('Pemrograman Web')
            ->assertSee('Statistika')
            ->assertSee('Belum Dinilai')
            ->assertSee('3,60')
            ->assertSee('1,75')
            ->assertSee('2,59')
            ->assertSee('28,50')
            ->assertSee('8 SKS');
    }

    public function test_nilai_tanpa_huruf_mutu_tidak_ikut_dihitung_ke_ips_dan_ipk(): void
    {
        [$user, $mahasiswa] = $this->siapkanDataKhsMultiSemester();

        $detailBelumDinilai = KrsDetail::query()
            ->where('kode_mk', 'IF203')
            ->firstOrFail();

        Nilai::query()->create([
            'nim' => $mahasiswa->nim,
            'kode_mk' => 'IF203',
            'krs_detail_id' => $detailBelumDinilai->id,
            'nilai_tugas' => 0,
            'nilai_uts' => 0,
            'nilai_uas' => 0,
            'nilai_akhir' => 0,
            'nilai_huruf' => null,
            'bobot' => 0.00,
        ]);

        $rekap = $mahasiswa->fresh()->rekapHasilStudi();

        $this->assertSame(11, $rekap['total_sks_dinilai']);
        $this->assertSame(8, $rekap['total_sks_lulus']);
        $this->assertSame(2.59, $rekap['ipk']);

        $this->actingAs($user)
            ->get(route('mahasiswa.khs.index'))
            ->assertOk()
            ->assertSee('Belum Dinilai')
            ->assertSee('2,59');
    }

    public function test_konversi_nilai_akhir_huruf_dan_bobot_sesuai_prd(): void
    {
        $this->assertSame(87.0, Nilai::hitungNilaiAkhir(80, 90, 86.67));
        $this->assertSame('A', Nilai::konversiHuruf(80));
        $this->assertSame('A-', Nilai::konversiHuruf(75));
        $this->assertSame('B+', Nilai::konversiHuruf(70));
        $this->assertSame('B', Nilai::konversiHuruf(65));
        $this->assertSame('C', Nilai::konversiHuruf(55));
        $this->assertSame('D', Nilai::konversiHuruf(40));
        $this->assertSame('E', Nilai::konversiHuruf(39.99));

        $this->assertSame(4.00, Nilai::konversiBobot(85));
        $this->assertSame(3.75, Nilai::konversiBobot('A-'));
        $this->assertSame(3.50, Nilai::konversiBobot('B+'));
        $this->assertSame(3.00, Nilai::konversiBobot('B'));
        $this->assertSame(2.00, Nilai::konversiBobot('C'));
        $this->assertSame(1.00, Nilai::konversiBobot('D'));
        $this->assertSame(0.00, Nilai::konversiBobot('E'));
    }

    public function test_khs_bisa_difilter_per_semester_dan_rincian_nilai_tampil_di_halaman_nilai(): void
    {
        [$user] = $this->siapkanDataKhsMultiSemester();

        $this->actingAs($user)
            ->get(route('mahasiswa.khs.index', ['semester' => 1]))
            ->assertOk()
            ->assertSee('Basis Data')
            ->assertSee('3,60')
            ->assertDontSee('Pemrograman Web');

        $this->actingAs($user)
            ->get(route('mahasiswa.khs.index', ['semester' => 99]))
            ->assertOk()
            ->assertSee('Basis Data')
            ->assertSee('Pemrograman Web');

        $this->actingAs($user)
            ->get(route('mahasiswa.nilai.index', ['semester' => 1]))
            ->assertOk()
            ->assertSee('Rincian Nilai Mata Kuliah')
            ->assertSee('85,00')
            ->assertSee('90,00')
            ->assertSee('4,00');
    }

    public function test_khs_menampilkan_pesan_kosong_jika_belum_ada_krs_disetujui(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        Mahasiswa::query()->create([
            'nim' => '412250088',
            'user_id' => $user->id,
            'nama' => 'Mahasiswa Baru',
            'jenis_kelamin' => 'P',
            'program_studi' => 'Informatika',
            'angkatan' => 2026,
            'semester_aktif' => 1,
            'jatah_sks' => 24,
            'status_akademik' => 'Aktif',
        ]);

        $this->actingAs($user)
            ->get(route('mahasiswa.khs.index'))
            ->assertOk()
            ->assertSee('Kartu Hasil Studi Belum Tersedia');

        $this->actingAs($user)
            ->get(route('mahasiswa.nilai.index'))
            ->assertOk()
            ->assertSee('Belum Ada Data Nilai');
    }

    public function test_khs_menampilkan_nol_koma_nol_nol_saat_krs_disetujui_belum_ada_nilai(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $dosenUser = User::factory()->create(['role' => 'dosen']);
        $dosen = Dosen::query()->create([
            'nidn' => '0412038809',
            'user_id' => $dosenUser->id,
            'nama' => 'Dr. Siti',
            'email' => 'siti@siakad.test',
            'jabatan' => 'Lektor',
            'program_studi' => 'Informatika',
            'is_wali' => true,
        ]);
        $kurikulum = Kurikulum::query()->create([
            'kode_kurikulum' => 'KUR-IF-2026',
            'nama_kurikulum' => 'Kurikulum 2026',
            'tahun_mulai' => 2026,
            'is_aktif' => true,
        ]);
        $kelas = Kelas::query()->create([
            'kode_kelas' => 'IF-26A',
            'nama_kelas' => 'IF 2026 A',
            'program_studi' => 'Informatika',
            'angkatan' => 2026,
            'kapasitas' => 40,
        ]);
        $mahasiswa = Mahasiswa::query()->create([
            'nim' => '412260001',
            'user_id' => $user->id,
            'dosen_wali_nidn' => $dosen->nidn,
            'kelas_id' => $kelas->id,
            'kurikulum_id' => $kurikulum->id,
            'nama' => 'Mahasiswa Belum Dinilai',
            'jenis_kelamin' => 'L',
            'program_studi' => 'Informatika',
            'angkatan' => 2026,
            'semester_aktif' => 1,
            'jatah_sks' => 24,
            'status_akademik' => 'Aktif',
        ]);
        MataKuliah::query()->create([
            'kode_mk' => 'IF101',
            'kurikulum_id' => $kurikulum->id,
            'nama_mk' => 'Algoritma Dasar',
            'sks' => 3,
            'semester' => 1,
            'program_studi' => 'Informatika',
            'kategori' => 'Wajib',
        ]);
        $jadwal = Jadwal::query()->create([
            'kode_mk' => 'IF101',
            'nidn' => $dosen->nidn,
            'kelas_id' => $kelas->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'R.101',
            'tahun_ajaran' => '2026/2027',
        ]);
        $krs = Krs::query()->create([
            'nim' => $mahasiswa->nim,
            'semester' => 1,
            'tahun_ajaran' => '2026/2027',
            'total_sks' => 3,
            'status' => 'disetujui',
            'verified_at' => now(),
        ]);
        KrsDetail::query()->create([
            'krs_id' => $krs->id,
            'jadwal_id' => $jadwal->id,
            'kode_mk' => 'IF101',
        ]);

        $this->actingAs($user)
            ->get(route('mahasiswa.khs.index'))
            ->assertOk()
            ->assertSee('0,00')
            ->assertSee('Belum Dinilai')
            ->assertSee('Belum ada nilai pada semester ini.');
    }

    /**
     * @return array{0: User, 1: Mahasiswa}
     */
    private function siapkanDataKhsMultiSemester(): array
    {
        $user = User::factory()->create([
            'username' => '412250001',
            'name' => 'Raka Pratama',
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
            'nim' => '412250001',
            'user_id' => $user->id,
            'dosen_wali_nidn' => $dosen->nidn,
            'kelas_id' => $kelas->id,
            'kurikulum_id' => $kurikulum->id,
            'nama' => 'Raka Pratama',
            'jenis_kelamin' => 'L',
            'program_studi' => 'Informatika',
            'angkatan' => 2025,
            'semester_aktif' => 2,
            'jatah_sks' => 24,
            'status_akademik' => 'Aktif',
        ]);

        $mataKuliahs = [
            ['IF101', 'Basis Data', 3, 1, '2025/2026', 'Senin'],
            ['IF102', 'Bahasa Inggris', 2, 1, '2025/2026', 'Selasa'],
            ['IF201', 'Pemrograman Web', 3, 2, '2025/2026', 'Rabu'],
            ['IF202', 'Kalkulus', 3, 2, '2025/2026', 'Kamis'],
            ['IF203', 'Statistika', 2, 2, '2025/2026', 'Jumat'],
        ];

        $jadwals = [];
        foreach ($mataKuliahs as [$kode, $nama, $sks, $sem, $ta, $hari]) {
            MataKuliah::query()->create([
                'kode_mk' => $kode,
                'kurikulum_id' => $kurikulum->id,
                'nama_mk' => $nama,
                'sks' => $sks,
                'semester' => $sem,
                'program_studi' => 'Informatika',
                'kategori' => 'Wajib',
            ]);

            $jadwals[$kode] = Jadwal::query()->create([
                'kode_mk' => $kode,
                'nidn' => $dosen->nidn,
                'kelas_id' => $kelas->id,
                'hari' => $hari,
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '10:00:00',
                'ruangan' => 'R.101',
                'tahun_ajaran' => $ta,
            ]);
        }

        $krs1 = Krs::query()->create([
            'nim' => $mahasiswa->nim,
            'semester' => 1,
            'tahun_ajaran' => '2025/2026',
            'total_sks' => 5,
            'status' => 'disetujui',
            'verified_at' => now(),
        ]);

        $krs2 = Krs::query()->create([
            'nim' => $mahasiswa->nim,
            'semester' => 2,
            'tahun_ajaran' => '2025/2026',
            'total_sks' => 8,
            'status' => 'disetujui',
            'verified_at' => now(),
        ]);

        $d1 = KrsDetail::query()->create(['krs_id' => $krs1->id, 'jadwal_id' => $jadwals['IF101']->id, 'kode_mk' => 'IF101']);
        $d2 = KrsDetail::query()->create(['krs_id' => $krs1->id, 'jadwal_id' => $jadwals['IF102']->id, 'kode_mk' => 'IF102']);
        $d3 = KrsDetail::query()->create(['krs_id' => $krs2->id, 'jadwal_id' => $jadwals['IF201']->id, 'kode_mk' => 'IF201']);
        $d4 = KrsDetail::query()->create(['krs_id' => $krs2->id, 'jadwal_id' => $jadwals['IF202']->id, 'kode_mk' => 'IF202']);
        KrsDetail::query()->create(['krs_id' => $krs2->id, 'jadwal_id' => $jadwals['IF203']->id, 'kode_mk' => 'IF203']);

        Nilai::query()->create([
            'nim' => $mahasiswa->nim,
            'kode_mk' => 'IF101',
            'krs_detail_id' => $d1->id,
            'nilai_tugas' => 85,
            'nilai_uts' => 90,
            'nilai_uas' => 88,
            'nilai_akhir' => 88.30,
            'nilai_huruf' => 'A',
            'bobot' => 4.00,
        ]);

        Nilai::query()->create([
            'nim' => $mahasiswa->nim,
            'kode_mk' => 'IF102',
            'krs_detail_id' => $d2->id,
            'nilai_tugas' => 70,
            'nilai_uts' => 68,
            'nilai_uas' => 65,
            'nilai_akhir' => 66.40,
            'nilai_huruf' => 'B',
            'bobot' => 3.00,
        ]);

        Nilai::query()->create([
            'nim' => $mahasiswa->nim,
            'kode_mk' => 'IF201',
            'krs_detail_id' => $d3->id,
            'nilai_tugas' => 75,
            'nilai_uts' => 72,
            'nilai_uas' => 74,
            'nilai_akhir' => 73.50,
            'nilai_huruf' => 'B+',
            'bobot' => 3.50,
        ]);

        Nilai::query()->create([
            'nim' => $mahasiswa->nim,
            'kode_mk' => 'IF202',
            'krs_detail_id' => $d4->id,
            'nilai_tugas' => 30,
            'nilai_uts' => 35,
            'nilai_uas' => 35,
            'nilai_akhir' => 34.50,
            'nilai_huruf' => 'E',
            'bobot' => 0.00,
        ]);

        return [$user, $mahasiswa];
    }
}
