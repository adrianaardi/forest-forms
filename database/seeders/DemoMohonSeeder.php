<?php

namespace Database\Seeders;

use App\Models\BahagianSupervisor;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * LOCAL TESTING ONLY. Fills borang_muat_naik_bahan with sample requests so that
 * /admin/dashboard-mohon has something to show.
 *
 *   php artisan db:seed --class=DemoMohonSeeder
 *
 * Every sample row has a token starting with "demo-", so running it again replaces
 * the old samples, and removing them all is a single query:
 *   DELETE FROM borang_muat_naik_bahan WHERE token LIKE 'demo-%';
 * Real rows are never touched. Do not run this on the live site.
 */
class DemoMohonSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->error('Refusing to seed demo data in production.');
            return;
        }

        // Use the bahagian already in your local database; add a few only if there are none.
        if (BahagianSupervisor::count() === 0) {
            foreach ([
                'Seksyen Pengurusan Dan Transformasi Digital',
                'Bahagian Perhutanan',
                'Bahagian Perlindungan Hutan',
                'Bahagian Penyelidikan Hutan',
                'Bahagian Khidmat Pengurusan',
            ] as $nama) {
                BahagianSupervisor::create(['nama_bahagian' => $nama, 'email_supervisor' => 'demo.penyelia@example.com']);
            }
        }
        $bahagian = BahagianSupervisor::all();

        // Replace earlier demo rows only.
        DB::table('borang_muat_naik_bahan')->where('token', 'like', 'demo-%')->delete();

        mt_srand(42); // same numbers every run
        $pick = fn (array $a) => $a[mt_rand(0, count($a) - 1)];

        $names    = ['Ahmad Faizal', 'Siti Aminah', 'Jonathan Anak Ringgit', 'Nurul Huda', 'Lee Wei Ming', 'Mohd Hafiz', 'Rose Anak Jimbun', 'Aizat Zulkifli'];
        $kandung  = ['Pengumuman', 'Foto', 'Event', 'Banner/Poster', 'Jawatan Kosong', 'Lain-lain'];
        $kemas    = ['Maklumat Baru', 'Pembetulan', 'Lain-lain'];
        $today    = Carbon::now();

        $rows = [];
        $n = 0;

        // Sample counts per month: all of 2026 up to today, plus a few in 2025 so the year filter has two years.
        $plan = [2025 => [10 => 3, 11 => 4, 12 => 6]];
        for ($m = 1; $m <= $today->month; $m++) {
            $plan[$today->year][$m] = mt_rand(4, 12);
        }

        foreach ($plan as $year => $months) {
            foreach ($months as $month => $count) {
                for ($i = 0; $i < $count; $i++) {
                    $maxDay = ($year === $today->year && $month === $today->month) ? $today->day : Carbon::create($year, $month, 1)->daysInMonth;
                    $created = Carbon::create($year, $month, mt_rand(1, $maxDay), mt_rand(8, 16), mt_rand(0, 59), 0);

                    $b      = $bahagian->random();
                    $jenisK = $pick($kandung);
                    $jenisP = $pick($kemas);
                    $n++;

                    $rows[] = [
                        'nama'                => $pick($names),
                        'jawatan'             => 'Pegawai Hutan',
                        'bahagian_id'         => $b->id,
                        'bahagian_nama'       => $b->nama_bahagian,
                        'telefon_email'       => '019-' . mt_rand(1000000, 9999999),
                        'tajuk_maklumat'      => 'Sampel ' . $jenisK . ' #' . $n,
                        'isi_kandungan'       => 'Data contoh untuk ujian dashboard.',
                        'jenis_kandungan'     => $jenisK,
                        'kandungan_lain'      => $jenisK === 'Lain-lain' ? 'Lain-lain (contoh)' : null,
                        'jenis_pengemaskinian' => $jenisP,
                        'pengemaskinian_lain' => $jenisP === 'Lain-lain' ? 'Lain-lain (contoh)' : null,
                        'fail_paths'          => json_encode([]),
                        'tarikh_mula'         => $created->copy()->addDays(2)->toDateString(),
                        'tarikh_akhir'        => $created->copy()->addDays(30)->toDateString(),
                        // older requests are mostly approved, recent ones mostly pending
                        'status'              => $created->diffInDays($today) > 20
                                                    ? $pick(['Diluluskan', 'Diluluskan', 'Diluluskan', 'Dalam Semakan'])
                                                    : $pick(['Pending', 'Pending', 'Dalam Semakan', 'Diluluskan']),
                        'supervisor_email'    => $b->email_supervisor,
                        'token'               => 'demo-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT),
                        'catatan_semakan'     => null,
                        'created_at'          => $created,
                        'updated_at'          => $created,
                    ];
                }
            }
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            DB::table('borang_muat_naik_bahan')->insert($chunk);
        }

        $this->command?->info(count($rows) . ' demo permohonan added (2025 and ' . $today->year . ').');
    }
}
