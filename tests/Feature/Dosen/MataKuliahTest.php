<?php

namespace Tests\Feature\Dosen;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MataKuliahTest extends TestCase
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
            $table->unsignedTinyInteger('sks');
            $table->unsignedTinyInteger('semester');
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
    }

    public function test_index_renders_courses_classes_and_schedule_information(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createCourse('IF301', 'Pemrograman Web', 3, 5);
        $classA = $this->createClass('IF-25A', 'Informatika 2025 A');
        $classB = $this->createClass('IF-25B', 'Informatika 2025 B');
        $this->createSchedule('0412038801', 'IF301', $classA, 'Senin', '08:00:00', '10:30:00', 'R.101', '2025/2026');
        $this->createSchedule('0412038801', 'IF301', $classA, 'Senin', '08:00:00', '10:30:00', 'R.101', '2026/2027');
        $this->createSchedule('0412038801', 'IF301', $classB, 'Selasa', '10:30:00', '13:00:00', 'R.102', '2026/2027');
        $this->actingAs($user);

        $response = $this->get(route('dosen.mata-kuliah.index'));

        $response->assertOk();
        $response->assertViewIs('dosen.mata-kuliah.index');
        $response->assertSeeText('IF301');
        $response->assertSeeText('Pemrograman Web');
        $response->assertSeeText('3 SKS');
        $response->assertSeeText('Semester 5');
        $response->assertSeeText('2 Kelas Diampu');
        $response->assertSeeText('IF-25A');
        $response->assertSeeText('Informatika 2025 A');
        $response->assertSeeText('IF-25B');
        $response->assertSeeText('Informatika 2025 B');
        $response->assertSeeText('2025/2026');
        $response->assertSeeText('2026/2027');
        $response->assertSeeText('Senin');
        $response->assertSeeText('08:00 - 10:30');
        $response->assertSeeText('R.101');
        $response->assertSee('aria-current="page"', false);

        $courses = $response->viewData('courses');
        $this->assertSame(1, $courses->count());
        $this->assertSame(2, $courses->first()['jumlah_kelas']);
        $this->assertSame(['IF-25A', 'IF-25B'], array_column($courses->first()['kelas'], 'kode_kelas'));
    }

    public function test_local_preview_opens_course_index_and_detail_without_authentication(): void
    {
        $this->createLecturer('0412038801');
        $this->createLecturer('0415048502');
        $this->createCourse('IF301', 'Pemrograman Web', 3, 5);
        $this->createCourse('IF302', 'Basis Data Privat', 3, 5);
        $previewClass = $this->createClass('IF-25A', 'Kelas Preview');
        $otherClass = $this->createClass('IF-25B', 'Kelas Dosen Lain');
        $this->createSchedule('0412038801', 'IF301', $previewClass, 'Senin', '08:00:00', '10:30:00', 'R.101', '2026/2027');
        $this->createSchedule('0415048502', 'IF302', $otherClass, 'Selasa', '08:00:00', '10:30:00', 'R.102', '2026/2027');
        $this->app->detectEnvironment(fn (): string => 'local');

        $indexResponse = $this->get(route('dosen.mata-kuliah.index'));
        $detailResponse = $this->get(route('dosen.mata-kuliah.show', ['kodeMk' => 'IF301']));

        $indexResponse->assertOk();
        $indexResponse->assertSeeText('Pemrograman Web');
        $indexResponse->assertDontSeeText('Basis Data Privat');
        $detailResponse->assertOk();
        $detailResponse->assertSeeText('Pemrograman Web');
        $detailResponse->assertDontSeeText('Kelas Dosen Lain');
    }

    public function test_index_only_shows_courses_and_classes_for_the_signed_in_lecturer(): void
    {
        $firstLecturer = $this->createLecturer('0412038801');
        $this->createLecturer('0415048502');
        $this->createCourse('IF301', 'Pemrograman Web', 3, 5);
        $firstClass = $this->createClass('IF-25A', 'Kelas Dosen Pertama');
        $secondClass = $this->createClass('IF-25B', 'Kelas Dosen Kedua');
        $this->createSchedule('0412038801', 'IF301', $firstClass, 'Senin', '08:00:00', '10:30:00', 'R.101', '2026/2027');
        $this->createSchedule('0415048502', 'IF301', $secondClass, 'Selasa', '08:00:00', '10:30:00', 'R.102', '2026/2027');
        $this->actingAs($firstLecturer);

        $response = $this->get(route('dosen.mata-kuliah.index'));

        $response->assertOk();
        $response->assertSeeText('Kelas Dosen Pertama');
        $response->assertDontSeeText('Kelas Dosen Kedua');
    }

    public function test_course_detail_renders_only_its_classes_and_schedules(): void
    {
        $user = $this->createLecturer('0412038801');
        $this->createCourse('IF301', 'Pemrograman Web', 3, 5);
        $classId = $this->createClass('IF-25A', 'Informatika 2025 A');
        $this->createSchedule('0412038801', 'IF301', $classId, 'Senin', '08:00:00', '10:30:00', 'R.101', '2026/2027');
        $this->actingAs($user);

        $response = $this->get(route('dosen.mata-kuliah.show', ['kodeMk' => 'IF301']));

        $response->assertOk();
        $response->assertViewIs('dosen.mata-kuliah.show');
        $response->assertSeeText('Pemrograman Web');
        $response->assertSeeText('Informatika 2025 A');
        $response->assertSeeText('2026/2027');
        $response->assertSeeText('Senin, 08:00 - 10:30');
        $response->assertSee('aria-current="page"', false);
    }

    public function test_course_detail_is_not_found_for_a_course_taught_only_by_another_lecturer(): void
    {
        $firstLecturer = $this->createLecturer('0412038801');
        $this->createLecturer('0415048502');
        $this->createCourse('IF302', 'Basis Data', 3, 5);
        $classId = $this->createClass('IF-25B', 'Informatika 2025 B');
        $this->createSchedule('0415048502', 'IF302', $classId, 'Selasa', '08:00:00', '10:30:00', 'R.102', '2026/2027');
        $this->actingAs($firstLecturer);

        $this->get(route('dosen.mata-kuliah.show', ['kodeMk' => 'IF302']))->assertNotFound();
    }

    public function test_empty_course_list_shows_an_empty_state(): void
    {
        $this->actingAs($this->createLecturer('0412038801'));

        $response = $this->get(route('dosen.mata-kuliah.index'));

        $response->assertOk();
        $response->assertSeeText('Belum ada mata kuliah yang diampu');
        $this->assertSame(0, $response->viewData('courses')->count());
    }

    public function test_guest_receives_unauthorized_response(): void
    {
        $this->get(route('dosen.mata-kuliah.index'))->assertUnauthorized();
    }

    public function test_non_lecturer_role_is_forbidden(): void
    {
        $this->actingAs($this->createUser('mahasiswa', '412250001'));

        $this->get(route('dosen.mata-kuliah.index'))->assertForbidden();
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

    private function createCourse(string $courseCode, string $courseName, int $sks, int $semester): void
    {
        DB::table('mata_kuliahs')->insert([
            'kode_mk' => $courseCode,
            'nama_mk' => $courseName,
            'sks' => $sks,
            'semester' => $semester,
        ]);
    }

    private function createClass(string $classCode, string $className): int
    {
        return DB::table('kelas')->insertGetId([
            'kode_kelas' => $classCode,
            'nama_kelas' => $className,
        ]);
    }

    private function createSchedule(
        string $nidn,
        string $courseCode,
        int $classId,
        string $day,
        string $startTime,
        string $endTime,
        string $room,
        string $academicYear
    ): void {
        DB::table('jadwals')->insert([
            'nidn' => $nidn,
            'kode_mk' => $courseCode,
            'kelas_id' => $classId,
            'hari' => $day,
            'jam_mulai' => $startTime,
            'jam_selesai' => $endTime,
            'ruangan' => $room,
            'tahun_ajaran' => $academicYear,
        ]);
    }
}
