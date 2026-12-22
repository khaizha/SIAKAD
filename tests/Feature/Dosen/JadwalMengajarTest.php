<?php

namespace Tests\Feature\Dosen;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class JadwalMengajarTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('username')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role');
            $table->timestamps();
        });

        Schema::create('dosens', function (Blueprint $table): void {
            $table->string('nidn')->primary();
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('program_studi');
        });

        Schema::create('mata_kuliahs', function (Blueprint $table): void {
            $table->string('kode_mk')->primary();
            $table->string('nama_mk');
            $table->unsignedTinyInteger('sks');
        });

        Schema::create('kelas', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_kelas');
        });

        Schema::create('jadwals', function (Blueprint $table): void {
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
    }

    public function test_authenticated_lecturer_sees_schedule_details_and_active_navigation(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createSchedule('0412038801', 'IF301', 'Pemrograman Web', 'Senin', '08:00:00', '10:30:00', '2026/2027');
        $this->actingAs($user);

        $response = $this->get(route('dosen.jadwal.index'));

        $response->assertOk();
        $response->assertViewIs('dosen.jadwal.index');
        $response->assertSeeText('Pemrograman Web');
        $response->assertSeeText('IF301');
        $response->assertSeeText('3 SKS');
        $response->assertSeeText('Kelas IF301');
        $response->assertSeeText('Senin');
        $response->assertSeeText('08:00 - 10:30');
        $response->assertSeeText('R.101');
        $response->assertSeeText('2026/2027');
        $response->assertSee('href="'.route('dosen.jadwal.index').'"', false);
        $response->assertSee('aria-current="page"', false);
    }

    public function test_local_preview_uses_only_the_configured_lecturer_schedules(): void
    {
        $this->createLecturer('0412038801');
        $this->createLecturer('0415048502');
        $this->createSchedule('0412038801', 'IF301', 'Jadwal Preview', 'Senin', '08:00:00', '10:30:00', '2026/2027');
        $this->createSchedule('0415048502', 'IF302', 'Jadwal Dosen Lain', 'Selasa', '08:00:00', '10:30:00', '2026/2027');
        $this->app->detectEnvironment(fn (): string => 'local');

        $response = $this->get(route('dosen.jadwal.index'));

        $response->assertOk();
        $response->assertSeeText('Jadwal Preview');
        $response->assertDontSeeText('Jadwal Dosen Lain');
        $this->assertSame('0412038801', $response->viewData('lecturer')['nidn']);
    }

    public function test_local_preview_does_not_override_an_authenticated_lecturer(): void
    {
        $this->createLecturer('0412038801');
        $authenticatedLecturer = $this->createLecturer('0415048502');
        $this->createSchedule('0412038801', 'IF301', 'Jadwal Preview', 'Senin', '08:00:00', '10:30:00', '2026/2027');
        $this->createSchedule('0415048502', 'IF302', 'Jadwal Dosen Login', 'Selasa', '08:00:00', '10:30:00', '2026/2027');
        $this->app->detectEnvironment(fn (): string => 'local');
        $this->actingAs($authenticatedLecturer);

        $response = $this->get(route('dosen.jadwal.index'));

        $response->assertOk();
        $response->assertSeeText('Jadwal Dosen Login');
        $response->assertDontSeeText('Jadwal Preview');
        $this->assertSame('0415048502', $response->viewData('lecturer')['nidn']);
    }

    public function test_local_preview_does_not_fall_back_when_the_configured_lecturer_is_missing(): void
    {
        $this->createLecturer('0415048502');
        $this->createSchedule('0415048502', 'IF302', 'Jadwal Dosen Lain', 'Selasa', '08:00:00', '10:30:00', '2026/2027');
        $this->app->detectEnvironment(fn (): string => 'local');

        $this->get(route('dosen.jadwal.index'))->assertForbidden();
    }

    public function test_lecturer_only_sees_their_own_schedules(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createLecturer('0415048502');
        $this->createSchedule('0412038801', 'IF301', 'Jadwal Milik Dosen Pertama', 'Senin', '08:00:00', '10:30:00', '2026/2027');
        $this->createSchedule('0415048502', 'IF302', 'Jadwal Privat Dosen Kedua', 'Selasa', '08:00:00', '10:30:00', '2026/2027');
        $this->actingAs($user);

        $response = $this->get(route('dosen.jadwal.index'));

        $response->assertOk();
        $response->assertSeeText('Jadwal Milik Dosen Pertama');
        $response->assertDontSeeText('Jadwal Privat Dosen Kedua');
    }

    public function test_academic_year_filter_only_returns_matching_schedules(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createSchedule('0412038801', 'IF201', 'Algoritma Lama', 'Senin', '08:00:00', '10:30:00', '2025/2026');
        $this->createSchedule('0412038801', 'IF301', 'Pemrograman Web Baru', 'Selasa', '08:00:00', '10:30:00', '2026/2027');
        $this->actingAs($user);

        $response = $this->get(route('dosen.jadwal.index', ['tahun_ajaran' => '2025/2026']));

        $response->assertOk();
        $response->assertSeeText('Algoritma Lama');
        $response->assertDontSeeText('Pemrograman Web Baru');
        $response->assertViewHas('selectedAcademicYear', '2025/2026');
    }

    public function test_schedules_are_ordered_by_weekday_then_start_time(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createSchedule('0412038801', 'IF101', 'Jadwal Senin Siang', 'Senin', '10:00:00', '11:00:00', '2026/2027');
        $this->createSchedule('0412038801', 'IF102', 'Jadwal Selasa Pagi', 'Selasa', '08:00:00', '09:00:00', '2026/2027');
        $this->createSchedule('0412038801', 'IF103', 'Jadwal Senin Pagi', 'Senin', '08:00:00', '09:00:00', '2026/2027');
        $this->createSchedule('0412038801', 'IF104', 'Jadwal Sabtu', 'Sabtu', '08:00:00', '09:00:00', '2026/2027');
        $this->actingAs($user);

        $response = $this->get(route('dosen.jadwal.index'));

        $response->assertOk();
        $this->assertSame([
            'Jadwal Senin Pagi',
            'Jadwal Senin Siang',
            'Jadwal Selasa Pagi',
            'Jadwal Sabtu',
        ], array_column($response->viewData('schedules'), 'nama_mk'));
    }

    public function test_empty_schedule_list_shows_empty_state(): void
    {
        $this->actingAs($this->createLecturer('0412038801'));

        $response = $this->get(route('dosen.jadwal.index'));

        $response->assertOk();
        $response->assertSeeText('Belum ada jadwal mengajar untuk tahun ajaran yang dipilih.');
        $this->assertSame([], $response->viewData('schedules'));
    }

    public function test_guest_receives_unauthorized_response(): void
    {
        $this->get(route('dosen.jadwal.index'))->assertUnauthorized();
    }

    public function test_non_lecturer_role_is_forbidden(): void
    {
        $this->actingAs($this->createUser('mahasiswa', '412250001'));

        $this->get(route('dosen.jadwal.index'))->assertForbidden();
    }

    public function test_lecturer_account_without_lecturer_record_is_forbidden(): void
    {
        $this->actingAs($this->createUser('dosen', 'dosen-tanpa-data'));

        $this->get(route('dosen.jadwal.index'))->assertForbidden();
    }

    private function createLecturer(string $nidn): User
    {
        $user = $this->createUser('dosen', $nidn);

        DB::table('dosens')->insert([
            'nidn' => $nidn,
            'user_id' => $user->getKey(),
            'nama' => "Dosen {$nidn}",
            'jabatan' => 'Lektor',
            'program_studi' => 'Informatika',
        ]);

        return $user;
    }

    private function createUser(string $role, string $username): User
    {
        $userId = DB::table('users')->insertGetId([
            'username' => $username,
            'name' => "Pengguna {$username}",
            'email' => "{$username}@siakad.test",
            'password' => 'unused-test-password',
            'role' => $role,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return User::query()->findOrFail($userId);
    }

    private function createSchedule(
        string $nidn,
        string $courseCode,
        string $courseName,
        string $day,
        string $startTime,
        string $endTime,
        string $academicYear
    ): void {
        DB::table('mata_kuliahs')->insert([
            'kode_mk' => $courseCode,
            'nama_mk' => $courseName,
            'sks' => 3,
        ]);

        $classId = DB::table('kelas')->insertGetId([
            'nama_kelas' => "Kelas {$courseCode}",
        ]);

        DB::table('jadwals')->insert([
            'nidn' => $nidn,
            'kode_mk' => $courseCode,
            'kelas_id' => $classId,
            'hari' => $day,
            'jam_mulai' => $startTime,
            'jam_selesai' => $endTime,
            'ruangan' => 'R.101',
            'tahun_ajaran' => $academicYear,
        ]);
    }
}
