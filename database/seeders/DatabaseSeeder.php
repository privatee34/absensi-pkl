<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Setting;
use App\Models\Schedule;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Pengaturan Default
        Setting::create([
            'organization_name' => 'SESKOAD (Sekolah Staf dan Komando Angkatan Darat)',
            'attendance_start'  => '06:00:00',
            'attendance_end'    => '09:00:00',
            'checkout_start'    => '15:00:00',
            'allowed_latitude'  => -6.92532609,
            'allowed_longitude' => 107.62814470,
            'allowed_radius'   => 200,
            'gps_required'      => true,
            'timezone'          => 'Asia/Jakarta',
        ]);

        // 2. Jadwal Default
        $days = [
            ['day' => 'Senin', 'start_time' => '07:00:00', 'end_time' => '16:00:00', 'active' => true, 'description' => 'Hari Kerja Normal'],
            ['day' => 'Selasa', 'start_time' => '07:00:00', 'end_time' => '16:00:00', 'active' => true, 'description' => 'Hari Kerja Normal'],
            ['day' => 'Rabu', 'start_time' => '07:00:00', 'end_time' => '16:00:00', 'active' => true, 'description' => 'Hari Kerja Normal'],
            ['day' => 'Kamis', 'start_time' => '07:00:00', 'end_time' => '16:00:00', 'active' => true, 'description' => 'Hari Kerja Normal'],
            ['day' => 'Jumat', 'start_time' => '07:00:00', 'end_time' => '16:30:00', 'active' => true, 'description' => 'Hari Kerja Normal'],
            ['day' => 'Sabtu', 'start_time' => '08:00:00', 'end_time' => '13:00:00', 'active' => false, 'description' => 'Akhir Pekan'],
            ['day' => 'Minggu', 'start_time' => '08:00:00', 'end_time' => '13:00:00', 'active' => false, 'description' => 'Libur'],
        ];

        foreach ($days as $d) {
            Schedule::create($d);
        }

        // 3. User Demo Admin
        User::create([
            'name'           => 'Admin Demo',
            'email'          => 'admin@pkl.test',
            'password'       => Hash::make('password'),
            'role'           => 'admin',
            'participant_id' => 'ADM-001',
            'phone'          => '081234567890',
            'status'         => 'active',
        ]);

        // 4. User Demo Pembimbing
        $supervisor = User::create([
            'name'           => 'Pembimbing Demo',
            'email'          => 'pembimbing@pkl.test',
            'password'       => Hash::make('password'),
            'role'           => 'supervisor',
            'participant_id' => 'SPV-001',
            'phone'          => '081298765432',
            'status'         => 'active',
        ]);

        // 5. User Demo Peserta 01
        $peserta1 = User::create([
            'name'           => 'Peserta Demo 01',
            'email'          => 'peserta1@pkl.test',
            'password'       => Hash::make('password'),
            'role'           => 'participant',
            'participant_id' => 'PKL-2026-001',
            'school'         => 'SMK Negeri 1 Jakarta',
            'major'          => 'Rekayasa Perangkat Lunak',
            'class_name'     => 'XII RPL 1',
            'phone'          => '085711223344',
            'status'         => 'active',
            'start_date'     => '2026-08-01',
            'end_date'       => '2026-11-30',
        ]);

        // 6. User Demo Peserta 02
        $peserta2 = User::create([
            'name'           => 'Peserta Demo 02',
            'email'          => 'peserta2@pkl.test',
            'password'       => Hash::make('password'),
            'role'           => 'participant',
            'participant_id' => 'PKL-2026-002',
            'school'         => 'SMK Negeri 2 Bandung',
            'major'          => 'Teknik Komputer dan Jaringan',
            'class_name'     => 'XII TKJ 2',
            'phone'          => '085755667788',
            'status'         => 'active',
            'start_date'     => '2026-08-01',
            'end_date'       => '2026-11-30',
        ]);

        // 7. User Demo Peserta 03
        $peserta3 = User::create([
            'name'           => 'Peserta Demo 03',
            'email'          => 'peserta3@pkl.test',
            'password'       => Hash::make('password'),
            'role'           => 'participant',
            'participant_id' => 'PKL-2026-003',
            'school'         => 'SMK Informatika Surabaya',
            'major'          => 'Multimedia & Desain',
            'class_name'     => 'XII MM 1',
            'phone'          => '085799001122',
            'status'         => 'active',
            'start_date'     => '2026-08-01',
            'end_date'       => '2026-11-30',
        ]);

        // 8. Riwayat Absensi Demo (Kemarin & Hari ini)
        $yesterday = Carbon::yesterday()->toDateString();
        $today = Carbon::today()->toDateString();

        Attendance::create([
            'user_id' => $peserta1->id,
            'attendance_date' => $yesterday,
            'check_in' => '07:05:12',
            'check_out' => '16:02:45',
            'check_in_latitude' => -6.92533000,
            'check_in_longitude' => 107.62815000,
            'check_in_accuracy' => 12.5,
            'check_out_latitude' => -6.92533500,
            'check_out_longitude' => 107.62814500,
            'check_out_accuracy' => 10.0,
            'status' => 'present',
            'notes' => 'Tepat waktu',
        ]);

        Attendance::create([
            'user_id' => $peserta2->id,
            'attendance_date' => $yesterday,
            'check_in' => '07:15:30',
            'check_out' => '16:00:10',
            'check_in_latitude' => -6.92534000,
            'check_in_longitude' => 107.62816000,
            'check_in_accuracy' => 15.0,
            'check_out_latitude' => -6.92533800,
            'check_out_longitude' => 107.62815500,
            'check_out_accuracy' => 11.2,
            'status' => 'present',
            'notes' => 'Hadir',
        ]);

        // Sample Leave Request
        LeaveRequest::create([
            'user_id' => $peserta3->id,
            'type' => 'sick',
            'date' => $today,
            'reason' => 'Demam dan flu berat, menyertakan surat dokter.',
            'status' => 'approved',
            'admin_note' => 'Disetujui. Istirahat yang cukup.',
            'reviewed_by' => $supervisor->id,
            'reviewed_at' => Carbon::now(),
        ]);

        Attendance::create([
            'user_id' => $peserta3->id,
            'attendance_date' => $today,
            'status' => 'sick',
            'notes' => 'Sakit (Surat Dokter)',
        ]);
    }
}
