<?php

namespace Tests\Feature\Dosen;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MahasiswaPerKelasTest extends TestCase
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
            $table->string('program_studi');
        });

        Schema::create('mata_kuliahs', function (Blueprint $table): void {
            $table->string('kode_mk')->primary();
            $table->string('nama_mk');
        });

        Schema::create('kelas', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_kelas')->unique();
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

        Schema::create('mahasiswas', function (Blueprint $table): void {
            $table->string('nim')->primary();
            $table->unsignedBigInteger('kelas_id')->nullable();
            $table->string('nama');
            $table->string('program_studi');
            $table->unsignedInteger('angkatan');
            $table->unsignedInteger('semester_aktif');
            $table->unsignedInteger('jatah_sks');
            $table->string('status_akademik');
        });

        Schema::create('krs', function (Blueprint $table): void {
            $table->id();
            $table->string('nim');
            $table->unsignedTinyInteger('semester');
            $table->string('tahun_ajaran');
            $table->unsignedTinyInteger('total_sks');
            $table->string('status');
        });

        Schema::create('krs_details', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('krs_id');
            $table->unsignedBigInteger('jadwal_id');
            $table->string('kode_mk');
        });
    }

    public function test_selected_class_lists_student_academic_information(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createCourse('IF301', 'Pemrograman Web');
        $classId = $this->createClass('IF-25A', 'Informatika 2025 A');
        $this->createSchedule('0412038801', 'IF301', $classId);
        $this->createStudent('412250001', 'Nadia Putri', $classId, 'Aktif');
        $this->actingAs($user);

        $response = $this->get(route('dosen.mahasiswa.index', [
            'kode_mk' => 'IF301',
            'kelas_id' => $classId,
        ]));

        $response->assertOk();
        $response->assertViewIs('dosen.mahasiswa.index');
        $response->assertSeeText('412250001');
        $response->assertSeeText('Nadia Putri');
        $response->assertSeeText('Informatika');
        $response->assertSeeText('2025');
        $response->assertSeeText('Aktif');
        $response->assertSee('aria-current="page"', false);
    }

    public function test_local_preview_opens_student_list_and_detail_without_authentication(): void
    {
        $this->createLecturer('0412038801');
        $this->createCourse('IF301', 'Pemrograman Web');
        $classId = $this->createClass('IF-25A', 'Informatika 2025 A');
        $this->createSchedule('0412038801', 'IF301', $classId);
        $this->createStudent('412250001', 'Nadia Putri', $classId, 'Aktif');
        $this->app->detectEnvironment(fn (): string => 'local');

        $indexResponse = $this->get(route('dosen.mahasiswa.index', [
            'kode_mk' => 'IF301',
            'kelas_id' => $classId,
        ]));
        $detailResponse = $this->get(route('dosen.mahasiswa.show', [
            'nim' => '412250001',
            'kode_mk' => 'IF301',
            'kelas_id' => $classId,
        ]));

        $indexResponse->assertOk();
        $indexResponse->assertSeeText('Nadia Putri');
        $detailResponse->assertOk();
        $detailResponse->assertSeeText('Nadia Putri');
    }

    public function test_course_and_class_options_are_limited_to_the_signed_in_lecturer(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createLecturer('0415048502');
        $this->createCourse('IF301', 'Pemrograman Web');
        $this->createCourse('IF302', 'Basis Data');
        $ownClass = $this->createClass('IF-25A', 'Kelas Dosen Pertama');
        $otherClass = $this->createClass('IF-25B', 'Kelas Dosen Kedua');
        $this->createSchedule('0412038801', 'IF301', $ownClass);
        $this->createSchedule('0415048502', 'IF302', $otherClass);
        $this->createStudent('412250001', 'Nadia Putri', $ownClass, 'Aktif');
        $this->createStudent('412250005', 'Raka Pratama', $otherClass, 'Aktif');
        $this->actingAs($user);

        $response = $this->get(route('dosen.mahasiswa.index', ['kode_mk' => 'IF301']));

        $response->assertOk();
        $response->assertSeeText('IF301');
        $response->assertDontSeeText('IF302');
        $response->assertSeeText('Kelas Dosen Pertama');
        $response->assertDontSeeText('Kelas Dosen Kedua');

        $this->get(route('dosen.mahasiswa.index', [
            'kode_mk' => 'IF302',
            'kelas_id' => $otherClass,
        ]))->assertNotFound();
    }

    public function test_search_matches_student_number(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createCourse('IF301', 'Pemrograman Web');
        $classId = $this->createClass('IF-25A', 'Informatika 2025 A');
        $this->createSchedule('0412038801', 'IF301', $classId);
        $this->createStudent('412250001', 'Nadia Putri', $classId, 'Aktif');
        $this->createStudent('412250002', 'Raka Pratama', $classId, 'Aktif');
        $this->actingAs($user);

        $response = $this->get(route('dosen.mahasiswa.index', [
            'kode_mk' => 'IF301',
            'kelas_id' => $classId,
            'search' => '412250001',
        ]));

        $response->assertOk();
        $response->assertSeeText('Nadia Putri');
        $response->assertDontSeeText('Raka Pratama');
    }

    public function test_search_matches_student_name(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createCourse('IF301', 'Pemrograman Web');
        $classId = $this->createClass('IF-25A', 'Informatika 2025 A');
        $this->createSchedule('0412038801', 'IF301', $classId);
        $this->createStudent('412250001', 'Nadia Putri', $classId, 'Aktif');
        $this->createStudent('412250002', 'Raka Pratama', $classId, 'Aktif');
        $this->actingAs($user);

        $response = $this->get(route('dosen.mahasiswa.index', [
            'kode_mk' => 'IF301',
            'kelas_id' => $classId,
            'search' => 'Raka',
        ]));

        $response->assertOk();
        $response->assertSeeText('Raka Pratama');
        $response->assertDontSeeText('Nadia Putri');
    }

    public function test_student_list_is_paginated(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createCourse('IF301', 'Pemrograman Web');
        $classId = $this->createClass('IF-25A', 'Informatika 2025 A');
        $this->createSchedule('0412038801', 'IF301', $classId);

        for ($studentNumber = 1; $studentNumber <= 16; $studentNumber++) {
            $nim = '41225'.str_pad((string) $studentNumber, 4, '0', STR_PAD_LEFT);
            $name = 'Mahasiswa '.str_pad((string) $studentNumber, 2, '0', STR_PAD_LEFT);
            $this->createStudent($nim, $name, $classId, 'Aktif');
        }

        $this->actingAs($user);

        $firstPage = $this->get(route('dosen.mahasiswa.index', [
            'kode_mk' => 'IF301',
            'kelas_id' => $classId,
        ]));

        $firstPage->assertOk();
        $firstPage->assertSeeText('Mahasiswa 01');
        $firstPage->assertDontSeeText('412250016');
        $this->assertSame(15, $firstPage->viewData('students')->count());
        $this->assertSame(16, $firstPage->viewData('students')->total());

        $secondPage = $this->get(route('dosen.mahasiswa.index', [
            'kode_mk' => 'IF301',
            'kelas_id' => $classId,
            'page' => 2,
        ]));

        $secondPage->assertOk();
        $secondPage->assertSeeText('412250016');
        $this->assertSame(1, $secondPage->viewData('students')->count());
    }

    public function test_empty_class_shows_an_empty_state(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createCourse('IF301', 'Pemrograman Web');
        $classId = $this->createClass('IF-25A', 'Informatika 2025 A');
        $this->createSchedule('0412038801', 'IF301', $classId);
        $this->actingAs($user);

        $response = $this->get(route('dosen.mahasiswa.index', [
            'kode_mk' => 'IF301',
            'kelas_id' => $classId,
        ]));

        $response->assertOk();
        $response->assertSeeText('Belum ada mahasiswa di kelas ini');
        $this->assertSame(0, $response->viewData('students')->total());
    }

    public function test_student_detail_shows_academic_status_and_related_krs(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createCourse('IF301', 'Pemrograman Web');
        $classId = $this->createClass('IF-25A', 'Informatika 2025 A');
        $scheduleId = $this->createSchedule('0412038801', 'IF301', $classId);
        $this->createStudent('412250001', 'Nadia Putri', $classId, 'Aktif');
        $this->createKrs('412250001', $scheduleId, 'IF301', 3, '2026/2027', 'disetujui');
        $this->actingAs($user);

        $response = $this->get(route('dosen.mahasiswa.show', [
            'nim' => '412250001',
            'kode_mk' => 'IF301',
            'kelas_id' => $classId,
        ]));

        $response->assertOk();
        $response->assertViewIs('dosen.mahasiswa.show');
        $response->assertSeeText('Nadia Putri');
        $response->assertSeeText('Aktif');
        $response->assertSeeText('Semester Aktif');
        $response->assertSeeText('2026/2027');
        $response->assertSeeText('Disetujui');
    }

    public function test_student_detail_cannot_open_a_student_from_another_class(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createCourse('IF301', 'Pemrograman Web');
        $ownClass = $this->createClass('IF-25A', 'Informatika 2025 A');
        $otherClass = $this->createClass('IF-25B', 'Informatika 2025 B');
        $this->createSchedule('0412038801', 'IF301', $ownClass);
        $this->createSchedule('0412038801', 'IF301', $otherClass);
        $this->createStudent('412250005', 'Raka Pratama', $otherClass, 'Aktif');
        $this->actingAs($user);

        $this->get(route('dosen.mahasiswa.show', [
            'nim' => '412250005',
            'kode_mk' => 'IF301',
            'kelas_id' => $ownClass,
        ]))->assertNotFound();
    }

    public function test_guest_receives_unauthorized_response(): void
    {
        $this->get(route('dosen.mahasiswa.index'))->assertUnauthorized();
    }

    public function test_non_lecturer_role_is_forbidden(): void
    {
        $this->actingAs($this->createUser('mahasiswa', '412250001'));

        $this->get(route('dosen.mahasiswa.index'))->assertForbidden();
    }

    private function createLecturer(string $nidn): User
    {
        $user = $this->createUser('dosen', $nidn);

        DB::table('dosens')->insert([
            'nidn' => $nidn,
            'user_id' => $user->getKey(),
            'nama' => "Dosen {$nidn}",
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

    private function createCourse(string $courseCode, string $courseName): void
    {
        DB::table('mata_kuliahs')->insert([
            'kode_mk' => $courseCode,
            'nama_mk' => $courseName,
        ]);
    }

    private function createClass(string $classCode, string $className): int
    {
        return DB::table('kelas')->insertGetId([
            'kode_kelas' => $classCode,
            'nama_kelas' => $className,
        ]);
    }

    private function createSchedule(string $nidn, string $courseCode, int $classId): int
    {
        return DB::table('jadwals')->insertGetId([
            'nidn' => $nidn,
            'kode_mk' => $courseCode,
            'kelas_id' => $classId,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:30:00',
            'ruangan' => 'R.101',
            'tahun_ajaran' => '2026/2027',
        ]);
    }

    private function createStudent(string $nim, string $name, int $classId, string $academicStatus): void
    {
        DB::table('mahasiswas')->insert([
            'nim' => $nim,
            'kelas_id' => $classId,
            'nama' => $name,
            'program_studi' => 'Informatika',
            'angkatan' => 2025,
            'semester_aktif' => 3,
            'jatah_sks' => 24,
            'status_akademik' => $academicStatus,
        ]);
    }

    private function createKrs(
        string $nim,
        int $scheduleId,
        string $courseCode,
        int $semester,
        string $academicYear,
        string $status
    ): void {
        $krsId = DB::table('krs')->insertGetId([
            'nim' => $nim,
            'semester' => $semester,
            'tahun_ajaran' => $academicYear,
            'total_sks' => 3,
            'status' => $status,
        ]);

        DB::table('krs_details')->insert([
            'krs_id' => $krsId,
            'jadwal_id' => $scheduleId,
            'kode_mk' => $courseCode,
        ]);
    }
}
