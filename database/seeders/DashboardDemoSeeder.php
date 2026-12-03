<?php

namespace Database\Seeders;

use App\Models\BorangAduanKerosakan;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;

/**
 * Fake ICT complaints so the admin dashboard has something to show.
 * LOCAL USE ONLY. Every row is named "[DEMO] ..." so it is easy to remove:
 *
 *   php artisan db:seed --class=DashboardDemoSeeder
 *   (remove later)  BorangAduanKerosakan::where('nama', 'like', '[DEMO]%')->delete();
 */
class DashboardDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command->error('DashboardDemoSeeder only runs when APP_ENV=local. Nothing was added.');
            return;
        }

        $kategori = ['CPU', 'CPU', 'Monitor', 'Printer', 'Printer', 'Scanner', 'Perisian', 'Internet', 'Internet', 'lain'];
        $status   = ['Belum Selesai', 'Belum Selesai', 'Dalam Tindakan', 'Dalam Tindakan', 'Tindakan Pembekal SAINS/Luar', 'Tangguh/KIV', 'Selesai', 'Selesai', 'Selesai', 'Selesai'];
        $bahagian = [
            'Management Services Division',
            'Licensing Division',
            'Social Forestry Division',
            'Forest Technology & Geospatial Division',
            'Research & Development Division',
            'Preventive & Enforcement Division',
            null,
        ];
        $brands = ['Dell', 'HP', 'Lenovo', 'Acer', 'Asus'];

        $wilayahs = Wilayah::all();

        for ($i = 1; $i <= 45; $i++) {
            $cat   = $kategori[array_rand($kategori)];
            $when  = now()->subDays(random_int(0, 85))->setTime(random_int(8, 16), random_int(0, 59));
            $wil   = $wilayahs->isNotEmpty() ? $wilayahs->random() : null;

            BorangAduanKerosakan::create([
                'nama'                 => "[DEMO] Pengadu {$i}",
                'jawatan'              => 'Pegawai',
                'bahagian'             => $bahagian[array_rand($bahagian)],
                'wilayah_id'           => $wil?->id,
                'wilayah'              => $wil?->nama_wilayah ?? 'Ibu Pejabat',
                'telefon'              => '082-000000',
                'emel'                 => "demo{$i}@example.com",
                'tarikh_aduan'         => $when->toDateString(),
                'masa_aduan'           => $when->toTimeString(),
                'kategori_masalah'     => $cat,
                'masalah_lain'         => $cat === 'lain' ? 'Masalah demo' : null,
                'no_siri'              => $cat === 'CPU' ? strtoupper(substr(md5((string) $i), 0, 9)) : null,
                'jenama'               => $cat === 'CPU' ? $brands[array_rand($brands)] : null,
                'keterangan_kerosakan' => 'Data demo untuk ujian dashboard.',
                'status'               => $status[array_rand($status)],
                'attachments'          => json_encode([]),
            ]);
        }

        $this->command->info('45 demo complaints added.');
    }
}
