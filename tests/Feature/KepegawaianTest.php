<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KepegawaianTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/employees')->assertRedirect(route('login'));
        $this->get('/payrolls')->assertRedirect(route('login'));
        $this->get('/reports')->assertRedirect(route('login'));
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => Hash::make('rahasia123'),
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->get('/dashboard')->assertStatus(200)->assertSee('Dashboard Ringkasan');

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_authenticated_user_can_manage_employees(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $createResponse = $this->post('/employees', [
            'nip' => 'PEG-TEST-001',
            'nama' => 'Budi Uji',
            'email' => 'budi.uji@test.local',
            'telepon' => '08123456789',
            'jabatan' => 'Analyst',
            'departemen' => 'IT',
            'status_kepegawaian' => 'Tetap',
            'tanggal_masuk' => '2025-01-10',
            'gaji_pokok_default' => 8000000,
            'tunjangan_default' => 1500000,
            'alamat' => 'Jakarta',
            'aktif' => '1',
        ]);

        $employee = Employee::where('nip', 'PEG-TEST-001')->firstOrFail();
        $createResponse->assertRedirect(route('employees.show', $employee));

        $this->get('/employees?search=Budi+Uji')
            ->assertStatus(200)
            ->assertSee('PEG-TEST-001');

        $this->put("/employees/{$employee->id}", [
            'nip' => 'PEG-TEST-001',
            'nama' => 'Budi Uji Updated',
            'email' => 'budi.uji@test.local',
            'telepon' => '08123456789',
            'jabatan' => 'Senior Analyst',
            'departemen' => 'IT',
            'status_kepegawaian' => 'Tetap',
            'tanggal_masuk' => '2025-01-10',
            'gaji_pokok_default' => 9000000,
            'tunjangan_default' => 2000000,
            'alamat' => 'Bandung',
            'aktif' => '1',
        ])->assertRedirect(route('employees.show', $employee));

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'nama' => 'Budi Uji Updated',
            'jabatan' => 'Senior Analyst',
        ]);

        $this->delete("/employees/{$employee->id}")
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    }

    public function test_authenticated_user_can_manage_payrolls_and_view_slip(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $employee = Employee::create([
            'nip' => 'PEG-PAY-001',
            'nama' => 'Sari Dewi',
            'email' => 'sari@test.local',
            'jabatan' => 'Staff Keuangan',
            'departemen' => 'Keuangan',
            'status_kepegawaian' => 'Tetap',
            'tanggal_masuk' => '2024-02-01',
            'gaji_pokok_default' => 7000000,
            'tunjangan_default' => 1000000,
            'aktif' => true,
        ]);

        $this->post('/payrolls', [
            'employee_id' => $employee->id,
            'periode_bulan' => 11,
            'periode_tahun' => 2026,
            'gaji_pokok' => 7000000,
            'tunjangan' => 1000000,
            'bonus' => 500000,
            'lembur' => 250000,
            'potongan' => 300000,
            'status_pembayaran' => 'Lunas',
            'tanggal_bayar' => '2026-11-25',
            'catatan' => 'Gaji November',
        ])->assertRedirect(route('payrolls.index', ['bulan' => 11, 'tahun' => 2026]));

        $payroll = Payroll::firstOrFail();
        $this->assertSame(8450000, $payroll->total_gaji);

        // Cegah duplikasi pegawai + bulan + tahun yang sama
        $this->post('/payrolls', [
            'employee_id' => $employee->id,
            'periode_bulan' => 11,
            'periode_tahun' => 2026,
            'gaji_pokok' => 7000000,
            'tunjangan' => 1000000,
            'bonus' => 0,
            'lembur' => 0,
            'potongan' => 0,
            'status_pembayaran' => 'Belum Dibayar',
        ])->assertSessionHasErrors('periode_tahun');

        // Uji generate massal untuk bulan berikutnya
        $this->post('/payrolls/generate-batch', [
            'periode_bulan' => 12,
            'periode_tahun' => 2026,
        ])->assertRedirect(route('payrolls.index', ['bulan' => 12, 'tahun' => 2026]));

        $this->assertDatabaseHas('payrolls', [
            'employee_id' => $employee->id,
            'periode_bulan' => 12,
            'periode_tahun' => 2026,
            'total_gaji' => 8000000,
        ]);

        $this->get(route('payrolls.slip', $payroll))
            ->assertStatus(200)
            ->assertSee('SLIP GAJI PEGAWAI')
            ->assertSee('Sari Dewi')
            ->assertSee('8.450.000');
    }

    public function test_reports_pages_and_csv_exports_work(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $employee = Employee::create([
            'nip' => 'PEG-REP-001',
            'nama' => 'Rudi Hartono',
            'email' => 'rudi@test.local',
            'jabatan' => 'Supervisor',
            'departemen' => 'Operasional',
            'status_kepegawaian' => 'Tetap',
            'tanggal_masuk' => '2023-05-01',
            'gaji_pokok_default' => 8500000,
            'tunjangan_default' => 1500000,
            'aktif' => true,
        ]);

        Payroll::create([
            'employee_id' => $employee->id,
            'periode_bulan' => 11,
            'periode_tahun' => 2026,
            'gaji_pokok' => 8500000,
            'tunjangan' => 1500000,
            'bonus' => 200000,
            'lembur' => 0,
            'potongan' => 200000,
            'total_gaji' => 10000000,
            'status_pembayaran' => 'Lunas',
            'tanggal_bayar' => '2026-11-25',
        ]);

        $this->get('/reports?bulan=11&tahun=2026')
            ->assertStatus(200)
            ->assertSee('Rudi Hartono')
            ->assertSee('Operasional')
            ->assertSee('10.000.000');

        $this->get('/reports/print?bulan=11&tahun=2026')
            ->assertStatus(200)
            ->assertSee('LAPORAN PENGGAJIAN PEGAWAI')
            ->assertSee('Rudi Hartono');

        $csvResponse = $this->get('/reports/export-csv?bulan=11&tahun=2026');
        $csvResponse->assertStatus(200);
        $this->assertStringContainsString('Rudi Hartono', $csvResponse->streamedContent());

        $empCsvResponse = $this->get('/reports/export-employees-csv');
        $empCsvResponse->assertStatus(200);
        $this->assertStringContainsString('PEG-REP-001', $empCsvResponse->streamedContent());
    }
}
