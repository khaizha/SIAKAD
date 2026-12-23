<?php

namespace Tests\Unit;

use App\Models\Jadwal;
use Tests\TestCase;

class JadwalWaktuTest extends TestCase
{
    private function jadwal(string $hari, string $mulai, string $selesai): Jadwal
    {
        return new Jadwal(['hari' => $hari, 'jam_mulai' => $mulai, 'jam_selesai' => $selesai]);
    }

    public function test_jam_beririsan_di_hari_sama_dianggap_bentrok(): void
    {
        $a = $this->jadwal('Senin', '08:00', '10:30');
        $b = $this->jadwal('Senin', '10:00', '12:00');

        $this->assertTrue($a->bentrokWaktuDengan($b));
        $this->assertTrue($b->bentrokWaktuDengan($a));
    }

    public function test_jam_bersambung_tidak_dianggap_bentrok(): void
    {
        $a = $this->jadwal('Senin', '08:00', '10:30');
        $b = $this->jadwal('Senin', '10:30', '13:00');

        $this->assertFalse($a->bentrokWaktuDengan($b));
    }

    public function test_hari_berbeda_tidak_dianggap_bentrok(): void
    {
        $a = $this->jadwal('Senin', '08:00', '10:30');
        $b = $this->jadwal('Selasa', '08:00', '10:30');

        $this->assertFalse($a->bentrokWaktuDengan($b));
    }

    public function test_jadwal_yang_berada_di_dalam_jadwal_lain_bentrok(): void
    {
        $a = $this->jadwal('Rabu', '08:00', '12:00');
        $b = $this->jadwal('Rabu', '09:00', '10:00');

        $this->assertTrue($a->bentrokWaktuDengan($b));
    }
}
