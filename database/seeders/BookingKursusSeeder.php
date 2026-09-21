<?php

namespace Database\Seeders;

use App\Models\BookingKursus;
use App\Models\BookingUser;
use Illuminate\Database\Seeder;

class BookingKursusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get an existing user ID (or default to ID 1) for the created_by field
        $createdBy = BookingUser::first()?->id ?? 1;

        $courses = [
            [
                'tajuk'            => 'Pengurusan Projek Sektor Awam',
                'penganjur'        => 'Institut Perkhidmatan Awam Sarawak',
                'ringkasan'        => 'Perancangan projek praktikal, pemantauan dan pelaporan untuk projek agensi negeri.',
                'lokasi'           => 'Wisma Bapa Malaysia, Kuching',
                'tarikh_mula'      => '2026-09-08',
                'tarikh_tamat'     => '2026-09-10',
                'jumlah_tempat'    => 30,
                'yuran'            => 450.00,
                'is_dalam_sarawak' => true,
                'created_by'       => $createdBy,
            ],
            [
                'tajuk'            => 'Analitik Data untuk Pelaporan Kerajaan',
                'penganjur'        => 'SDEC',
                'ringkasan'        => 'Kemahiran praktikal hamparan dan papan pemuka untuk pelaporan jabatan.',
                'lokasi'           => 'Kampung Digital, Miri',
                'tarikh_mula'      => '2026-09-22',
                'tarikh_tamat'     => '2026-09-24',
                'jumlah_tempat'    => 25,
                'yuran'            => 620.00,
                'is_dalam_sarawak' => true,
                'created_by'       => $createdBy,
            ],
            [
                'tajuk'            => 'Penyelaras Keselamatan & Kesihatan Pekerjaan',
                'penganjur'        => 'NIOSH Sarawak',
                'ringkasan'        => 'Tugas OSH statutori, pengenalpastian bahaya dan pelaporan insiden.',
                'lokasi'           => 'Pusat Sivik Sibu, Sibu',
                'tarikh_mula'      => '2026-10-06',
                'tarikh_tamat'     => '2026-10-08',
                'jumlah_tempat'    => 20,
                'yuran'            => 780.00,
                'is_dalam_sarawak' => true,
                'created_by'       => $createdBy,
            ],
            [
                'tajuk'            => 'Kepimpinan Strategik untuk Pegawai Kanan',
                'penganjur'        => 'INTAN',
                'ringkasan'        => 'Makmal kepimpinan yang merangkumi strategi, pengurusan pihak berkepentingan dan perubahan.',
                'lokasi'           => 'INTAN Bukit Kiara, Kuala Lumpur',
                'tarikh_mula'      => '2026-10-20',
                'tarikh_tamat'     => '2026-10-24',
                'jumlah_tempat'    => 12,
                'yuran'            => 2450.00,
                'is_dalam_sarawak' => false,
                'created_by'       => $createdBy,
            ],
            [
                'tajuk'            => 'Perolehan Awam Lanjutan',
                'penganjur'        => 'Kementerian Kewangan',
                'ringkasan'        => 'Penilaian tender, pentadbiran kontrak dan kesediaan audit.',
                'lokasi'           => 'Pusat Konvensyen Antarabangsa Putrajaya, Putrajaya',
                'tarikh_mula'      => '2026-11-03',
                'tarikh_tamat'     => '2026-11-06',
                'jumlah_tempat'    => 15,
                'yuran'            => 1980.00,
                'is_dalam_sarawak' => false,
                'created_by'       => $createdBy,
            ],
            [
                'tajuk'            => 'Kesedaran Keselamatan Siber untuk Agensi',
                'penganjur'        => 'Keselamatan Siber Malaysia',
                'ringkasan'        => 'Landskap ancaman, tindak balas insiden dan amalan perlindungan data.',
                'lokasi'           => 'Pusat Latihan Cyjaya, Selangor',
                'tarikh_mula'      => '2026-11-17',
                'tarikh_tamat'     => '2026-11-19',
                'jumlah_tempat'    => 18,
                'yuran'            => 1650.00,
                'is_dalam_sarawak' => false,
                'created_by'       => $createdBy,
            ],
        ];

        foreach ($courses as $course) {
            BookingKursus::create($course);
        }
    }
}