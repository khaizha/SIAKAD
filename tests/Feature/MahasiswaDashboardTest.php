<?php

namespace Tests\Feature;

use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MahasiswaDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get(route('mahasiswa.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_bukan_mahasiswa_tidak_bisa_membuka_dashboard(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);

        $this->actingAs($dosen)
            ->get(route('mahasiswa.dashboard'))
            ->assertForbidden();
    }

    public function test_dashboard_menampilkan_profil_total_sks_dan_ipk(): void
    {
        [$user] = $this->buatMahasiswaDenganNilai();

        $this->actingAs($user)
            ->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee('412250001')
            ->assertSee('Raka Pratama')
            ->assertSee('Informatika')
            ->assertSee('Semester 3')
            ->assertSee('10 SKS')
            ->assertSee('3,50')
            ->assertSee('Ringkasan IPK')
            ->assertSee('Belum ada nilai')
            ->assertSee('Profil')
            ->assertDontSee('>Dashboard<', false);
    }

    public function test_dashboard_aman_saat_sks_dan_nilai_masih_nol(): void
    {
        $user = User::factory()->create([
            'username' => '412250090',
            'name' => 'Mahasiswa Baru',
            'role' => 'mahasiswa',
        ]);

        Mahasiswa::query()->create([
            'nim' => '412250090',
            'user_id' => $user->id,
            'nama' => 'Mahasiswa Baru',
            'jenis_kelamin' => 'L',
            'program_studi' => 'Informatika',
            'angkatan' => 2026,
            'semester_aktif' => 1,
            'jatah_sks' => 24,
            'status_akademik' => 'Aktif',
        ]);

        $this->actingAs($user)
            ->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee('0 SKS')
            ->assertSee('0,00')
            ->assertSee('Belum ada KRS yang disetujui.');
    }

    public function test_mahasiswa_bisa_masuk_dan_melihat_dashboard(): void
    {
        [$user] = $this->buatMahasiswaDenganNilai();

        $this->post(route('login'), [
            'username' => $user->username,
            'password' => 'password123',
        ])->assertRedirect(route('mahasiswa.dashboard'));

        $this->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee('Raka Pratama');
    }

    public function test_admin_dan_dosen_diarahkan_ke_dashboard_masing_masing(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => 'password123']);
        $dosen = User::factory()->create(['role' => 'dosen', 'password' => 'password123']);

        DB::table('dosens')->insert([
            'nidn' => '0412038801',
            'user_id' => $dosen->id,
            'nama' => $dosen->name,
            'email' => $dosen->email,
            'jabatan' => 'Dosen',
            'program_studi' => 'Informatika',
            'is_wali' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->post(route('login.store'), [
            'username' => $admin->username,
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->post(route('login.store'), [
            'username' => $dosen->username,
            'password' => 'password123',
        ])->assertRedirect(route('dosen.dashboard'));

        $this->get(route('dosen.dashboard'))->assertOk();
    }

    /**
     * @return array{0: User, 1: Mahasiswa}
     */
    private function buatMahasiswaDenganNilai(): array
    {
        $user = User::factory()->create([
            'username' => '412250001',
            'name' => 'Raka Pratama',
            'password' => 'password123',
            'role' => 'mahasiswa',
        ]);

        $dosenUser = User::factory()->create(['role' => 'dosen']);

        DB::table('dosens')->insert([
            'nidn' => '0412038801',
            'user_id' => $dosenUser->id,
            'nama' => 'Dr. Ahmad Fauzi, M.T.',
            'email' => 'ahmad.fauzi@siakad.test',
            'jabatan' => 'Lektor',
            'program_studi' => 'Informatika',
            'is_wali' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $kurikulumId = DB::table('kurikulums')->insertGetId([
            'kode_kurikulum' => 'KUR-IF-2022',
            'nama_kurikulum' => 'Kurikulum Informatika 2022',
            'tahun_mulai' => 2022,
            'is_aktif' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $kelasId = DB::table('kelas')->insertGetId([
            'kode_kelas' => 'IF-25A',
            'nama_kelas' => 'IF 2025 A',
            'program_studi' => 'Informatika',
            'angkatan' => 2025,
            'kapasitas' => 40,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('mata_kuliahs')->insert([
            [
                'kode_mk' => 'IF201',
                'kurikulum_id' => $kurikulumId,
                'nama_mk' => 'Basis Data',
                'sks' => 3,
                'semester' => 2,
                'program_studi' => 'Informatika',
                'kategori' => 'Wajib',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF202',
                'kurikulum_id' => $kurikulumId,
                'nama_mk' => 'Algoritma',
                'sks' => 3,
                'semester' => 2,
                'program_studi' => 'Informatika',
                'kategori' => 'Wajib',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF301',
                'kurikulum_id' => $kurikulumId,
                'nama_mk' => 'Pemrograman Web',
                'sks' => 4,
                'semester' => 3,
                'program_studi' => 'Informatika',
                'kategori' => 'Wajib',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $jadwal = [];
        foreach (['IF201', 'IF202', 'IF301'] as $kode) {
            $jadwal[$kode] = DB::table('jadwals')->insertGetId([
                'kode_mk' => $kode,
                'nidn' => '0412038801',
                'kelas_id' => $kelasId,
                'hari' => 'Senin',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '10:00:00',
                'ruangan' => 'R-101',
                'tahun_ajaran' => $kode === 'IF301' ? '2026/2027' : '2025/2026',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $mahasiswa = Mahasiswa::query()->create([
            'nim' => '412250001',
            'user_id' => $user->id,
            'nama' => 'Raka Pratama',
            'jenis_kelamin' => 'L',
            'program_studi' => 'Informatika',
            'angkatan' => 2025,
            'semester_aktif' => 3,
            'jatah_sks' => 24,
            'status_akademik' => 'Aktif',
        ]);

        $krsLalu = Krs::query()->create([
            'nim' => $mahasiswa->nim,
            'semester' => 2,
            'tahun_ajaran' => '2025/2026',
            'total_sks' => 6,
            'status' => 'disetujui',
            'verified_at' => now(),
        ]);

        Krs::query()->create([
            'nim' => $mahasiswa->nim,
            'semester' => 3,
            'tahun_ajaran' => '2026/2027',
            'total_sks' => 4,
            'status' => 'disetujui',
            'verified_at' => now(),
        ]);

        $detailBasisData = DB::table('krs_details')->insertGetId([
            'krs_id' => $krsLalu->id,
            'jadwal_id' => $jadwal['IF201'],
            'kode_mk' => 'IF201',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $detailAlgoritma = DB::table('krs_details')->insertGetId([
            'krs_id' => $krsLalu->id,
            'jadwal_id' => $jadwal['IF202'],
            'kode_mk' => 'IF202',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('nilais')->insert([
            [
                'nim' => $mahasiswa->nim,
                'kode_mk' => 'IF201',
                'krs_detail_id' => $detailBasisData,
                'nilai_akhir' => 85,
                'nilai_huruf' => 'A',
                'bobot' => 4.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim' => $mahasiswa->nim,
                'kode_mk' => 'IF202',
                'krs_detail_id' => $detailAlgoritma,
                'nilai_akhir' => 70,
                'nilai_huruf' => 'B+',
                'bobot' => 3.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        return [$user, $mahasiswa];
    }
}
