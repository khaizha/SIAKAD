<?php

return [
    /*
    | Tahun ajaran aktif. Dipakai sebagai nilai default di form jadwal
    | dan sebagai filter jadwal yang tampil di halaman KRS mahasiswa.
    | FORMAT HARUS SAMA dengan kolom krs.tahun_ajaran (koordinasi dgn Dika & Dilla).
    */
    'tahun_ajaran_aktif' => env('SIAKAD_TAHUN_AJARAN', '2026/2027'),
];
