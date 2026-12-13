<?php

namespace Tests\Feature\Dosen;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role');
            $table->timestamps();
        });

        Schema::create('dosens', function (Blueprint $table) {
            $table->string('nidn')->primary();
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('program_studi');
        });

        Schema::create('mata_kuliahs', function (Blueprint $table) {
            $table->string('kode_mk')->primary();
            $table->string('nama_mk');
            $table->integer('sks');
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas');
        });

        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->string('nidn');
            $table->string('kode_mk');
            $table->unsignedBigInteger('kelas_id');
            $table->string('hari');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('ruangan');
            $table->string('tahun_ajaran');
        });

        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->string('nim')->primary();
            $table->string('nama');
            $table->string('dosen_wali_nidn')->nullable();
        });

        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->string('nim');
            $table->integer('semester');
            $table->integer('total_sks');
            $table->string('status');
        });

        $this->seedDashboardData();
    }

    private function seedDashboardData(): void
    {
        $userId = DB::table('users')->insertGetId([
            'username' => '0412038801',
            'name' => 'Dr. Ahmad Fauzi, M.T.',
            'email' => 'ahmad.fauzi@siakad.test',
            'password' => 'unused-test-password',
            'role' => 'dosen',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('dosens')->insert([
            'nidn' => '0412038801',
            'user_id' => $userId,
            'nama' => 'Dr. Ahmad Fauzi, M.T.',
            'jabatan' => 'Lektor Kepala',
            'program_studi' => 'Informatika',
        ]);

        DB::table('mata_kuliahs')->insert([
            'kode_mk' => 'IF301',
            'nama_mk' => 'Pemrograman Web',
            'sks' => 3,
        ]);

        DB::table('kelas')->insert([
            'id' => 1,
            'nama_kelas' => 'Informatika 2025 A',
        ]);

        DB::table('jadwals')->insert([
            'nidn' => '0412038801',
            'kode_mk' => 'IF301',
            'kelas_id' => 1,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:30:00',
            'ruangan' => 'R.101',
            'tahun_ajaran' => '2026/2027',
        ]);

        DB::table('mahasiswas')->insert([
            'nim' => '250101001',
            'nama' => 'Nadia Putri Pratama',
            'dosen_wali_nidn' => '0412038801',
        ]);

        DB::table('krs')->insert([
            'nim' => '250101001',
            'semester' => 3,
            'total_sks' => 21,
            'status' => 'menunggu',
        ]);
    }

    public function test_dosen_dashboard_renders_successfully_with_expected_view_and_data(): void
    {
        $this->signInAsLecturer();

        $response = $this->get(route('dosen.dashboard'));

        $response->assertOk();
        $response->assertViewIs('dosen.dashboard');
        $response->assertViewHasAll([
            'academicTerm',
            'lecturer',
            'stats',
            'schedules',
            'pendingKrs',
        ]);
    }

    public function test_dosen_dashboard_displays_lecturer_summary_schedules_and_pending_krs(): void
    {
        $this->signInAsLecturer();

        $response = $this->get(route('dosen.dashboard'));

        $response->assertOk();
        $response->assertSeeText('Dashboard Dosen');
        $response->assertSeeText('Mata Kuliah Diampu');
        $response->assertSeeText('Jadwal Mengajar');
        $response->assertSeeText('Pemrograman Web');
        $response->assertSeeText('Antrean KRS Wali');
        $response->assertSeeText('Nadia Putri Pratama');
    }

    public function test_dosen_dashboard_includes_responsive_navigation_and_vite_assets(): void
    {
        $this->signInAsLecturer();

        $response = $this->get(route('dosen.dashboard'));

        $response->assertOk();
        $response->assertSee('data-dosen-sidebar', false);
        $response->assertSee('data-dosen-sidebar-open', false);
        $renderedPage = $response->getContent();

        $this->assertTrue(
            str_contains($renderedPage, 'build/assets/')
            || str_contains($renderedPage, 'resources/css/app.css')
        );
    }

    public function test_guest_cannot_fall_back_to_the_first_lecturer_for_dashboard_data(): void
    {
        $this->get(route('dosen.dashboard'))->assertUnauthorized();
    }

    public function test_local_preview_opens_dashboard_as_the_configured_lecturer(): void
    {
        $this->app->detectEnvironment(fn (): string => 'local');

        $response = $this->get(route('dosen.dashboard'));

        $response->assertOk();
        $this->assertSame('0412038801', $response->viewData('lecturer')['nidn']);
    }

    public function test_preview_is_disabled_in_production_for_all_dosen_pages(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $routes = [
            route('dosen.dashboard'),
            route('dosen.jadwal.index'),
            route('dosen.mata-kuliah.index'),
            route('dosen.mata-kuliah.show', ['kodeMk' => 'IF301']),
            route('dosen.mahasiswa.index'),
            route('dosen.mahasiswa.show', ['nim' => '250101001']),
        ];

        foreach ($routes as $route) {
            $this->get($route)->assertUnauthorized();
        }
    }

    private function signInAsLecturer(): void
    {
        $this->actingAs(User::query()->findOrFail(1));
    }
}
