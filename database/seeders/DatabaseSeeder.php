<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi data awal admin, pegawai, dan riwayat penggajian.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kepegawaian.test'],
            [
                'name' => 'Administrator HR',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'hr@kepegawaian.test'],
            [
                'name' => 'Staf Keuangan & HR',
                'password' => Hash::make('password'),
                'role' => 'hr',
            ]
        );

        $employeesData = [
            [
                'nip' => 'PEG-2024-001',
                'nama' => 'Budi Santoso',
                'email' => 'budi.santoso@perusahaan.test',
                'telepon' => '081234567801',
                'jabatan' => 'Lead Software Engineer',
                'departemen' => 'IT',
                'status_kepegawaian' => 'Tetap',
                'tanggal_masuk' => '2022-03-15',
                'gaji_pokok_default' => 12000000,
                'tunjangan_default' => 2500000,
                'alamat' => 'Jl. Merdeka No. 12, Jakarta Selatan',
                'aktif' => true,
            ],
            [
                'nip' => 'PEG-2024-002',
                'nama' => 'Siti Rahmawati',
                'email' => 'siti.rahma@perusahaan.test',
                'telepon' => '081234567802',
                'jabatan' => 'Finance Manager',
                'departemen' => 'Keuangan',
                'status_kepegawaian' => 'Tetap',
                'tanggal_masuk' => '2021-07-01',
                'gaji_pokok_default' => 11500000,
                'tunjangan_default' => 2200000,
                'alamat' => 'Jl. Sudirman Kav. 8, Jakarta Pusat',
                'aktif' => true,
            ],
            [
                'nip' => 'PEG-2024-003',
                'nama' => 'Andi Wijaya',
                'email' => 'andi.wijaya@perusahaan.test',
                'telepon' => '081234567803',
                'jabatan' => 'HR Specialist',
                'departemen' => 'SDM',
                'status_kepegawaian' => 'Tetap',
                'tanggal_masuk' => '2023-01-10',
                'gaji_pokok_default' => 7500000,
                'tunjangan_default' => 1250000,
                'alamat' => 'Jl. Ahmad Yani No. 45, Bekasi',
                'aktif' => true,
            ],
            [
                'nip' => 'PEG-2024-004',
                'nama' => 'Dewi Lestari',
                'email' => 'dewi.lestari@perusahaan.test',
                'telepon' => '081234567804',
                'jabatan' => 'Backend Developer',
                'departemen' => 'IT',
                'status_kepegawaian' => 'Tetap',
                'tanggal_masuk' => '2023-06-12',
                'gaji_pokok_default' => 9500000,
                'tunjangan_default' => 1750000,
                'alamat' => 'Jl. Kemang Raya No. 21, Jakarta Selatan',
                'aktif' => true,
            ],
            [
                'nip' => 'PEG-2025-005',
                'nama' => 'Rizky Pratama',
                'email' => 'rizky.pratama@perusahaan.test',
                'telepon' => '081234567805',
                'jabatan' => 'Digital Marketing',
                'departemen' => 'Pemasaran',
                'status_kepegawaian' => 'Kontrak',
                'tanggal_masuk' => '2025-02-03',
                'gaji_pokok_default' => 6800000,
                'tunjangan_default' => 1000000,
                'alamat' => 'Jl. Margonda Raya No. 88, Depok',
                'aktif' => true,
            ],
            [
                'nip' => 'PEG-2025-006',
                'nama' => 'Nadia Kusuma',
                'email' => 'nadia.kusuma@perusahaan.test',
                'telepon' => '081234567806',
                'jabatan' => 'Staff Akuntansi',
                'departemen' => 'Keuangan',
                'status_kepegawaian' => 'Tetap',
                'tanggal_masuk' => '2024-04-18',
                'gaji_pokok_default' => 7200000,
                'tunjangan_default' => 1200000,
                'alamat' => 'Jl. Bintaro Utama No. 5, Tangerang Selatan',
                'aktif' => true,
            ],
            [
                'nip' => 'PEG-2025-007',
                'nama' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@perusahaan.test',
                'telepon' => '081234567807',
                'jabatan' => 'Supervisor Operasional',
                'departemen' => 'Operasional',
                'status_kepegawaian' => 'Tetap',
                'tanggal_masuk' => '2022-11-07',
                'gaji_pokok_default' => 8200000,
                'tunjangan_default' => 1500000,
                'alamat' => 'Jl. Raya Bogor Km. 24, Jakarta Timur',
                'aktif' => true,
            ],
            [
                'nip' => 'PEG-2026-008',
                'nama' => 'Putri Maharani',
                'email' => 'putri.maharani@perusahaan.test',
                'telepon' => '081234567808',
                'jabatan' => 'UI/UX Designer Intern',
                'departemen' => 'IT',
                'status_kepegawaian' => 'Magang',
                'tanggal_masuk' => '2026-09-01',
                'gaji_pokok_default' => 3500000,
                'tunjangan_default' => 500000,
                'alamat' => 'Jl. Tebet Barat No. 19, Jakarta Selatan',
                'aktif' => true,
            ],
        ];

        $employees = [];
        foreach ($employeesData as $data) {
            $employees[] = Employee::updateOrCreate(['nip' => $data['nip']], $data);
        }

        $current = Carbon::now();
        $previous = Carbon::now()->subMonth();

        foreach ($employees as $index => $employee) {
            // Data gaji bulan sebelumnya (semua Lunas)
            $bonusPrev = $index % 2 === 0 ? 500000 : 250000;
            $lemburPrev = $index % 3 === 0 ? 350000 : 0;
            $potonganPrev = (int) round($employee->gaji_pokok_default * 0.03);

            Payroll::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'periode_bulan' => $previous->month,
                    'periode_tahun' => $previous->year,
                ],
                [
                    'gaji_pokok' => $employee->gaji_pokok_default,
                    'tunjangan' => $employee->tunjangan_default,
                    'bonus' => $bonusPrev,
                    'lembur' => $lemburPrev,
                    'potongan' => $potonganPrev,
                    'total_gaji' => Payroll::hitungTotal(
                        $employee->gaji_pokok_default,
                        $employee->tunjangan_default,
                        $bonusPrev,
                        $lemburPrev,
                        $potonganPrev
                    ),
                    'status_pembayaran' => 'Lunas',
                    'tanggal_bayar' => $previous->copy()->endOfMonth()->toDateString(),
                    'catatan' => 'Pembayaran gaji rutin bulanan',
                ]
            );

            // Data gaji bulan berjalan (sebagian Lunas, sebagian Belum Dibayar)
            $isPaid = $index < 5;
            $bonusCurr = $index === 0 ? 1000000 : ($index % 2 === 1 ? 300000 : 0);
            $lemburCurr = $index % 2 === 0 ? 400000 : 150000;
            $potonganCurr = (int) round($employee->gaji_pokok_default * 0.03);

            Payroll::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'periode_bulan' => $current->month,
                    'periode_tahun' => $current->year,
                ],
                [
                    'gaji_pokok' => $employee->gaji_pokok_default,
                    'tunjangan' => $employee->tunjangan_default,
                    'bonus' => $bonusCurr,
                    'lembur' => $lemburCurr,
                    'potongan' => $potonganCurr,
                    'total_gaji' => Payroll::hitungTotal(
                        $employee->gaji_pokok_default,
                        $employee->tunjangan_default,
                        $bonusCurr,
                        $lemburCurr,
                        $potonganCurr
                    ),
                    'status_pembayaran' => $isPaid ? 'Lunas' : 'Belum Dibayar',
                    'tanggal_bayar' => $isPaid ? $current->copy()->day(min(25, $current->daysInMonth))->toDateString() : null,
                    'catatan' => $isPaid ? 'Sudah ditransfer ke rekening pegawai' : 'Menunggu persetujuan keuangan',
                ]
            );
        }
    }
}
