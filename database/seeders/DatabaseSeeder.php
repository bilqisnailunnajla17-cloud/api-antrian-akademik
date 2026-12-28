<?php

namespace Database\Seeders;

use App\Models\Counter;
use App\Models\Service;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $demoPassword = (string) env('DEMO_PASSWORD', 'password');

        // Sample Counters
        if (Counter::count() === 0) {
            Counter::create([
                'counter_number' => '1',
                'name' => 'Loket 1 - Pelayanan Akademik',
                'status' => 'open',
            ]);
            Counter::create([
                'counter_number' => '2',
                'name' => 'Loket 2 - Layanan Administrasi & Surat',
                'status' => 'open',
            ]);
            Counter::create([
                'counter_number' => '3',
                'name' => 'Loket 3 - Legalisir & Kemahasiswaan',
                'status' => 'open',
            ]);
        }

        // Sample Services
        if (Service::count() === 0) {
            Service::create([
                'code' => 'KRS',
                'name' => 'Konsultasi KRS & Akademik',
                'description' => 'Konsultasi kartu rencana studi, persetujuan dosen wali, revisi nilai',
                'estimated_duration' => 15,
                'is_active' => true,
            ]);
            Service::create([
                'code' => 'SRT',
                'name' => 'Surat Keterangan Aktif Kuliah',
                'description' => 'Penerbitan surat aktif untuk beasiswa, instansi, atau tunjangan',
                'estimated_duration' => 10,
                'is_active' => true,
            ]);
            Service::create([
                'code' => 'LGL',
                'name' => 'Legalisir Transkrip & Ijazah',
                'description' => 'Legalisir cap basah dan verifikasi keabsahan dokumen akademik',
                'estimated_duration' => 10,
                'is_active' => true,
            ]);
            Service::create([
                'code' => 'CUT',
                'name' => 'Pengajuan Cuti / Berhenti Kuliah',
                'description' => 'Prosedur cuti akademik semester dan pengurusan kelengkapan berkas',
                'estimated_duration' => 20,
                'is_active' => true,
            ]);
        }

        // Sample Students for testing Mahasiswa lookup
        $sampleStudents = [
            [
                'nim' => '202401001',
                'nama' => 'Budi Santoso',
                'prodi' => 'Teknik Informatika',
                'status' => 'Aktif',
            ],
            [
                'nim' => '202401002',
                'nama' => 'Siti Rahmawati',
                'prodi' => 'Sistem Informasi',
                'status' => 'Aktif',
            ],
            [
                'nim' => '202401003',
                'nama' => 'Ahmad Fauzi',
                'prodi' => 'Teknologi Informasi',
                'status' => 'Aktif',
            ],
            [
                'nim' => '202401004',
                'nama' => 'Dewi Lestari',
                'prodi' => 'Ilmu Komputer',
                'status' => 'Aktif',
            ],
        ];

        foreach ($sampleStudents as $studentData) {
            Student::firstOrCreate(
                ['nim' => $studentData['nim']],
                $studentData
            );

            $studentUser = User::query()->firstOrNew(['nim' => $studentData['nim']]);
            $studentUser->forceFill([
                'name' => $studentData['nama'],
                'email' => $studentData['nim'].'@student.harkatnegeri.ac.id',
                'role' => User::ROLE_MAHASISWA,
                'nim' => $studentData['nim'],
                'password' => $demoPassword,
            ])->save();
        }

        // Default Admin & Petugas accounts (role di-set eksplisit via forceFill karena tidak fillable)
        $admin = User::query()->firstOrNew(['email' => 'admin@harkatnegeri.ac.id']);
        $admin->forceFill([
            'name' => 'Admin Akademik',
            'role' => User::ROLE_ADMIN,
            'nim' => null,
            'password' => $demoPassword,
        ])->save();

        $petugas = User::query()->firstOrNew(['email' => 'petugas@harkatnegeri.ac.id']);
        $petugas->forceFill([
            'name' => 'Petugas Loket 1',
            'role' => User::ROLE_PETUGAS,
            'nim' => null,
            'password' => $demoPassword,
        ])->save();
    }
}
