<?php

namespace Tests\Feature\Dosen;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MahasiswaBimbinganTest extends TestCase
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

        Schema::create('mahasiswas', function (Blueprint $table): void {
            $table->string('nim')->primary();
            $table->string('dosen_wali_nidn')->nullable();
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
    }

    public function test_index_lists_academic_details_for_only_the_signed_in_lecturer(): void
    {
        $lecturer = $this->createLecturer('0412038801');
        $this->createLecturer('0415048502');
        $this->createStudent('412250001', 'Nadia Putri', '0412038801', 'Aktif');
        $this->createStudent('412250002', 'Raka Pratama', '0415048502', 'Cuti');
        $this->actingAs($lecturer);

        $response = $this->get(route('dosen.mahasiswa-bimbingan.index'));

        $response->assertOk();
        $response->assertViewIs('dosen.mahasiswa-bimbingan.index');
        $response->assertSeeText('412250001');
        $response->assertSeeText('Nadia Putri');
        $response->assertSeeText('Informatika');
        $response->assertSeeText('2025');
        $response->assertSeeText('Semester Aktif');
        $response->assertSeeText('3');
        $response->assertSeeText('Aktif');
        $response->assertDontSeeText('412250002');
        $response->assertDontSeeText('Raka Pratama');
    }

    public function test_search_matches_student_number(): void
    {
        $lecturer = $this->createLecturer('0412038801');
        $this->createStudent('412250001', 'Nadia Putri', '0412038801', 'Aktif');
        $this->createStudent('412250002', 'Raka Pratama', '0412038801', 'Cuti');
        $this->actingAs($lecturer);

        $response = $this->get(route('dosen.mahasiswa-bimbingan.index', ['search' => '412250001']));

        $response->assertOk();
        $response->assertSeeText('Nadia Putri');
        $response->assertDontSeeText('Raka Pratama');
    }

    public function test_search_matches_student_name(): void
    {
        $lecturer = $this->createLecturer('0412038801');
        $this->createStudent('412250001', 'Nadia Putri', '0412038801', 'Aktif');
        $this->createStudent('412250002', 'Raka Pratama', '0412038801', 'Cuti');
        $this->actingAs($lecturer);

        $response = $this->get(route('dosen.mahasiswa-bimbingan.index', ['search' => 'Raka']));

        $response->assertOk();
        $response->assertSeeText('Raka Pratama');
        $response->assertDontSeeText('Nadia Putri');
    }

    public function test_student_list_is_paginated_at_fifteen_records(): void
    {
        $lecturer = $this->createLecturer('0412038801');

        for ($studentNumber = 1; $studentNumber <= 16; $studentNumber++) {
            $nim = '41225'.str_pad((string) $studentNumber, 4, '0', STR_PAD_LEFT);
            $name = 'Mahasiswa '.str_pad((string) $studentNumber, 2, '0', STR_PAD_LEFT);
            $this->createStudent($nim, $name, '0412038801', 'Aktif');
        }

        $this->actingAs($lecturer);

        $firstPage = $this->get(route('dosen.mahasiswa-bimbingan.index'));

        $firstPage->assertOk();
        $firstPage->assertSeeText('Mahasiswa 01');
        $firstPage->assertDontSeeText('412250016');
        $this->assertSame(15, $firstPage->viewData('students')->count());
        $this->assertSame(16, $firstPage->viewData('students')->total());

        $secondPage = $this->get(route('dosen.mahasiswa-bimbingan.index', ['page' => 2]));

        $secondPage->assertOk();
        $secondPage->assertSeeText('412250016');
        $this->assertSame(1, $secondPage->viewData('students')->count());
    }

    public function test_student_detail_shows_academic_information_and_krs_summary(): void
    {
        $lecturer = $this->createLecturer('0412038801');
        $this->createStudent('412250001', 'Nadia Putri', '0412038801', 'Aktif');
        DB::table('krs')->insert([
            'nim' => '412250001',
            'semester' => 3,
            'tahun_ajaran' => '2026/2027',
            'total_sks' => 21,
            'status' => 'disetujui',
        ]);
        $this->actingAs($lecturer);

        $response = $this->get(route('dosen.mahasiswa-bimbingan.show', ['nim' => '412250001']));

        $response->assertOk();
        $response->assertViewIs('dosen.mahasiswa-bimbingan.show');
        $response->assertSeeText('Nadia Putri');
        $response->assertSeeText('412250001');
        $response->assertSeeText('Informatika');
        $response->assertSeeText('Angkatan');
        $response->assertSeeText('Semester Aktif');
        $response->assertSeeText('Jatah SKS');
        $response->assertSeeText('Aktif');
        $response->assertSeeText('Riwayat KRS');
        $response->assertSeeText('2026/2027');
        $response->assertSeeText('21 SKS pada KRS');
        $response->assertSeeText('Disetujui');
    }

    public function test_student_detail_returns_not_found_for_another_lecturers_student(): void
    {
        $lecturer = $this->createLecturer('0412038801');
        $this->createLecturer('0415048502');
        $this->createStudent('412250002', 'Raka Pratama', '0415048502', 'Aktif');
        $this->actingAs($lecturer);

        $this->get(route('dosen.mahasiswa-bimbingan.show', ['nim' => '412250002']))
            ->assertNotFound();
    }

    public function test_empty_advising_roster_shows_an_empty_state(): void
    {
        $lecturer = $this->createLecturer('0412038801');
        $this->actingAs($lecturer);

        $response = $this->get(route('dosen.mahasiswa-bimbingan.index'));

        $response->assertOk();
        $response->assertSeeText('Belum ada mahasiswa bimbingan');
        $this->assertSame(0, $response->viewData('students')->total());
    }

    public function test_local_preview_opens_advising_roster_without_authentication(): void
    {
        $this->createLecturer('0412038801');
        $this->createLecturer('0415048502');
        $this->createStudent('412250001', 'Nadia Putri', '0412038801', 'Aktif');
        $this->createStudent('412250002', 'Raka Pratama', '0415048502', 'Aktif');
        $this->app->detectEnvironment(fn (): string => 'local');

        $indexResponse = $this->get(route('dosen.mahasiswa-bimbingan.index'));
        $detailResponse = $this->get(route('dosen.mahasiswa-bimbingan.show', ['nim' => '412250001']));

        $indexResponse->assertOk();
        $indexResponse->assertSeeText('Nadia Putri');
        $indexResponse->assertDontSeeText('Raka Pratama');
        $detailResponse->assertOk();
        $detailResponse->assertSeeText('Nadia Putri');
    }

    public function test_local_preview_does_not_bypass_authentication_in_production(): void
    {
        $this->createLecturer('0412038801');
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->get(route('dosen.mahasiswa-bimbingan.index'))->assertUnauthorized();
    }

    public function test_non_lecturer_role_is_forbidden(): void
    {
        $this->actingAs($this->createUser('mahasiswa', '412250001'));

        $this->get(route('dosen.mahasiswa-bimbingan.index'))->assertForbidden();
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

    private function createStudent(string $nim, string $name, string $adviserNidn, string $status): void
    {
        DB::table('mahasiswas')->insert([
            'nim' => $nim,
            'dosen_wali_nidn' => $adviserNidn,
            'nama' => $name,
            'program_studi' => 'Informatika',
            'angkatan' => 2025,
            'semester_aktif' => 3,
            'jatah_sks' => 24,
            'status_akademik' => $status,
        ]);
    }
}
