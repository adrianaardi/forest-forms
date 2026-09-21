<?php

namespace Database\Seeders;

use App\Models\BookingUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BookingUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultPassword = Hash::make('password123'); 

        BookingUser::updateOrCreate(
            ['email' => 'sibu.supervisor@example.com'],
            [
                'name' => 'Supervisor Sibu',
                'password' => $defaultPassword,
                'bahagian' => null,
                'jawatan' => 'Supervisor',
                'phone' => '0123456782',
                'wilayah_id' => 1,
                'supervisor_id' => null,
                'status' => 'approved',
                'can_book' => false,
                'is_supervisor' => true,
                'is_hod' => false,
                'is_accountant' => false,
                'email_verified_at' => now(),
            ]
        );
    }
}