<?php

namespace App\Http\Requests\Admin;

use App\Models\Jadwal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class JadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dibatasi middleware admin (Izha)
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'ruangan'      => trim((string) $this->input('ruangan')),
            'tahun_ajaran' => trim((string) $this->input('tahun_ajaran')),
            'jam_mulai'    => substr((string) $this->input('jam_mulai'), 0, 5),
            'jam_selesai'  => substr((string) $this->input('jam_selesai'), 0, 5),
        ]);
    }

    public function rules(): array
    {
        return [
            'kode_mk'      => ['required', 'exists:mata_kuliahs,kode_mk'],
            'nidn'         => ['required', 'exists:dosens,nidn'],
            'kelas_id'     => ['required', 'exists:kelas,id'],
            'hari'         => ['required', Rule::in(Jadwal::HARI)],
            'jam_mulai'    => ['required', 'date_format:H:i'],
            'jam_selesai'  => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'ruangan'      => ['required', 'string', 'max:30'],
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
        ];
    }

    public function attributes(): array
    {
        return [
            'kode_mk'      => 'mata kuliah',
            'nidn'         => 'dosen pengampu',
            'kelas_id'     => 'kelas',
            'hari'         => 'hari',
            'jam_mulai'    => 'jam mulai',
            'jam_selesai'  => 'jam selesai',
            'ruangan'      => 'ruangan',
            'tahun_ajaran' => 'tahun ajaran',
        ];
    }

    public function messages(): array
    {
        return [
            'required'          => ':attribute wajib diisi.',
            'exists'            => ':attribute yang dipilih tidak valid.',
            'in'                => ':attribute yang dipilih tidak valid.',
            'date_format'       => 'Format :attribute harus JJ:MM.',
            'tahun_ajaran.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ];
    }

    /** Validasi anti-bentrok: jalan hanya kalau validasi dasar sudah lolos. */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $ruangan = $this->input('ruangan');
                $nidn = $this->input('nidn');

                $bentrok = Jadwal::cariBentrok(
                    $this->input('tahun_ajaran'),
                    $this->input('hari'),
                    $this->input('jam_mulai'),
                    $this->input('jam_selesai'),
                    $ruangan,
                    $nidn,
                    $this->route('jadwal')?->id, // saat edit, abaikan jadwal itu sendiri
                );

                foreach ($bentrok as $j) {
                    $alasan = [];
                    if (strcasecmp($j->ruangan, $ruangan) === 0) {
                        $alasan[] = "ruangan {$j->ruangan} sudah dipakai";
                    }
                    if ($j->nidn === $nidn) {
                        $namaDosen = $j->dosen->nama ?? $j->nidn;
                        $alasan[] = "dosen {$namaDosen} sudah mengajar";
                    }

                    $namaMk = $j->mataKuliah->nama_mk ?? $j->kode_mk;
                    $namaKelas = $j->kelas->nama_kelas ?? '-';

                    $validator->errors()->add(
                        'bentrok',
                        ucfirst(implode(' dan ', $alasan))
                        . " pada {$j->hari} {$j->jam_label} ({$namaMk}, kelas {$namaKelas})."
                    );
                }
            },
        ];
    }
}
