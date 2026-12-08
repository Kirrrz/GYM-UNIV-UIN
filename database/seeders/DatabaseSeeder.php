<?php

namespace Database\Seeders;

use App\Models\BmiRecord;
use App\Models\GymStory;
use App\Models\LostFoundReport;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@gym.test',
        ], [
            'name' => 'Admin Gym',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $demoUser = User::updateOrCreate([
            'email' => 'user@gym.test',
        ], [
            'name' => 'Ahmad Fauzi',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $members = [
            ['GYM-2026052001', 'Ahmad Fauzi', '221230001', 'mahasiswa', 'bulanan', 'renewal', '1 bulan', 'Lunas', '2026-05-20', $demoUser->id, 'user@gym.test'],
            ['GYM-2026052002', 'Siti Aisyah', '221230002', 'mahasiswa', 'harian', 'renewal', '1 hari', 'Lunas', '2026-05-20', null, 'siti@gym.test'],
            ['GYM-2026052003', 'Rizky Maulana', '221230003', 'mahasiswa', 'bulanan', 'baru', '3 bulan', 'Lunas', '2026-05-19', null, 'rizky@gym.test'],
            ['GYM-2026052004', 'Nadia Putri', '221230004', 'mahasiswa', 'harian', 'baru', '1 hari', 'Menunggu Verifikasi', '2026-05-18', null, 'nadia@gym.test'],
        ];

        foreach ($members as [$code, $name, $nim, $status, $package, $type, $duration, $paymentStatus, $date, $userId, $email]) {
            Member::updateOrCreate(['nim' => $nim], [
                'user_id' => $userId,
                'member_code' => $code,
                'name' => $name,
                'email' => $email,
                'status' => $status,
                'package' => $package,
                'registration_type' => $type,
                'duration' => $duration,
                'payment_method' => 'QRIS',
                'payment_status' => $paymentStatus,
                'paid_at' => $paymentStatus === 'Lunas' ? $date : null,
                'price' => Member::priceFor($package, $type, $duration),
                'joined_at' => $date,
                'expires_at' => Member::expiresAtFrom($date, $duration)->toDateString(),
                'is_active' => $paymentStatus === 'Lunas',
            ]);
        }

        if (BmiRecord::where('user_id', $demoUser->id)->count() === 0) {
            foreach ([24.8, 24.2, 23.7, 23.1, 22.6] as $idx => $bmi) {
                BmiRecord::create([
                    'user_id' => $demoUser->id,
                    'name' => $demoUser->name,
                    'age' => 21,
                    'gender' => 'Laki-laki',
                    'height' => 172,
                    'weight' => round($bmi * 1.72 * 1.72, 1),
                    'target_weight' => 66,
                    'activity' => 'Sedang',
                    'bmi' => $bmi,
                    'category' => 'Normal',
                    'created_at' => now()->subMonths(4 - $idx),
                    'updated_at' => now()->subMonths(4 - $idx),
                ]);
            }
        }

        GymStory::updateOrCreate(['nim' => '221230001'], [
            'student_name' => 'Ahmad Fauzi',
            'title' => 'Perjalanan Turun 10 kg',
            'quote' => 'Konsistensi harian membuat hasil besar terasa mungkin.',
            'youtube_url' => 'https://www.youtube.com/',
            'is_published' => true,
        ]);

        LostFoundReport::updateOrCreate(['item_name' => 'Botol Minum Hitam'], [
            'reporter_name' => 'Resepsionis Gym',
            'nim' => null,
            'report_type' => 'barang_hilang',
            'last_location' => 'Ruang Cardio',
            'description' => 'Botol minum hitam ditemukan dekat treadmill.',
            'status' => 'diproses',
            'priority' => 'normal',
            'reported_at' => now(),
        ]);

        LostFoundReport::updateOrCreate(['item_name' => 'Treadmill 02'], [
            'reporter_name' => 'Petugas Gym',
            'nim' => null,
            'report_type' => 'maintenance_alat',
            'last_location' => 'Area Cardio',
            'description' => 'Sabuk treadmill terasa berat dan perlu dicek.',
            'status' => 'terbuka',
            'priority' => 'tinggi',
            'reported_at' => now(),
        ]);
    }
}
