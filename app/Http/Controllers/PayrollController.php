<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PayrollController extends Controller
{
    /**
     * Menampilkan daftar data penggajian beserta filter periode dan status.
     */
    public function index(Request $request): View
    {
        $query = Payroll::with('employee');

        if ($search = trim((string) $request->input('search'))) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        if ($bulan = $request->integer('bulan')) {
            $query->where('periode_bulan', $bulan);
        }

        if ($tahun = $request->integer('tahun')) {
            $query->where('periode_tahun', $tahun);
        }

        if ($departemen = $request->input('departemen')) {
            $query->whereHas('employee', fn ($q) => $q->where('departemen', $departemen));
        }

        if ($status = $request->input('status_pembayaran')) {
            $query->where('status_pembayaran', $status);
        }

        $totalNominalFilter = (clone $query)->sum('total_gaji');

        $payrolls = $query
            ->orderByDesc('periode_tahun')
            ->orderByDesc('periode_bulan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('payrolls.index', [
            'payrolls' => $payrolls,
            'totalNominalFilter' => $totalNominalFilter,
            'daftarBulan' => Payroll::daftarBulan(),
            'departemenList' => Employee::departemenList(),
            'statusList' => Payroll::statusPembayaranList(),
            'tahunList' => $this->availableYears(),
        ]);
    }

    /**
     * Menampilkan form input gaji pegawai.
     */
    public function create(Request $request): View
    {
        $employees = Employee::where('aktif', true)->orderBy('nama')->get();

        return view('payrolls.create', [
            'employees' => $employees,
            'selectedEmployeeId' => $request->integer('employee_id') ?: null,
            'daftarBulan' => Payroll::daftarBulan(),
            'statusList' => Payroll::statusPembayaranList(),
            'defaultBulan' => Carbon::now()->month,
            'defaultTahun' => Carbon::now()->year,
        ]);
    }

    /**
     * Menyimpan data gaji pegawai baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayroll($request);

        $payroll = Payroll::create($validated);

        return redirect()
            ->route('payrolls.index', [
                'bulan' => $payroll->periode_bulan,
                'tahun' => $payroll->periode_tahun,
            ])
            ->with('success', 'Data gaji pegawai berhasil disimpan.');
    }

    /**
     * Menampilkan form edit data gaji.
     */
    public function edit(Payroll $payroll): View
    {
        $employees = Employee::orderBy('nama')->get();

        return view('payrolls.edit', [
            'payroll' => $payroll,
            'employees' => $employees,
            'daftarBulan' => Payroll::daftarBulan(),
            'statusList' => Payroll::statusPembayaranList(),
        ]);
    }

    /**
     * Memperbarui data gaji pegawai.
     */
    public function update(Request $request, Payroll $payroll): RedirectResponse
    {
        $validated = $this->validatePayroll($request, $payroll);

        $payroll->update($validated);

        return redirect()
            ->route('payrolls.index', [
                'bulan' => $payroll->periode_bulan,
                'tahun' => $payroll->periode_tahun,
            ])
            ->with('success', 'Data gaji pegawai berhasil diperbarui.');
    }

    /**
     * Menghapus data gaji pegawai.
     */
    public function destroy(Payroll $payroll): RedirectResponse
    {
        $payroll->delete();

        return redirect()
            ->route('payrolls.index')
            ->with('success', 'Data gaji pegawai berhasil dihapus.');
    }

    /**
     * Membuat slip gaji massal untuk seluruh pegawai aktif yang belum memiliki slip pada periode dipilih.
     */
    public function generateBatch(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'periode_bulan' => ['required', 'integer', 'between:1,12'],
            'periode_tahun' => ['required', 'integer', 'between:2020,2100'],
        ]);

        $bulan = (int) $data['periode_bulan'];
        $tahun = (int) $data['periode_tahun'];

        $existingEmployeeIds = Payroll::where('periode_bulan', $bulan)
            ->where('periode_tahun', $tahun)
            ->pluck('employee_id')
            ->all();

        $employees = Employee::where('aktif', true)
            ->whereNotIn('id', $existingEmployeeIds)
            ->get();

        $createdCount = 0;
        foreach ($employees as $employee) {
            Payroll::create([
                'employee_id' => $employee->id,
                'periode_bulan' => $bulan,
                'periode_tahun' => $tahun,
                'gaji_pokok' => $employee->gaji_pokok_default,
                'tunjangan' => $employee->tunjangan_default,
                'bonus' => 0,
                'lembur' => 0,
                'potongan' => 0,
                'total_gaji' => Payroll::hitungTotal(
                    $employee->gaji_pokok_default,
                    $employee->tunjangan_default,
                    0,
                    0,
                    0
                ),
                'status_pembayaran' => 'Belum Dibayar',
                'tanggal_bayar' => null,
                'catatan' => 'Dibuat otomatis dari gaji acuan pegawai',
            ]);
            $createdCount++;
        }

        $namaBulan = Payroll::daftarBulan()[$bulan] ?? $bulan;

        if ($createdCount === 0) {
            return redirect()
                ->route('payrolls.index', ['bulan' => $bulan, 'tahun' => $tahun])
                ->with('info', "Seluruh pegawai aktif sudah memiliki data gaji untuk periode {$namaBulan} {$tahun}.");
        }

        return redirect()
            ->route('payrolls.index', ['bulan' => $bulan, 'tahun' => $tahun])
            ->with('success', "Berhasil membuat {$createdCount} data gaji otomatis untuk periode {$namaBulan} {$tahun}.");
    }

    /**
     * Menampilkan halaman slip gaji siap cetak untuk satu data payroll.
     */
    public function slip(Payroll $payroll): View
    {
        $payroll->load('employee');

        return view('payrolls.slip', compact('payroll'));
    }

    /**
     * Validasi input payroll, pencegahan duplikasi periode, dan kalkulasi total gaji di server.
     *
     * @return array<string, mixed>
     */
    private function validatePayroll(Request $request, ?Payroll $payroll = null): array
    {
        $validated = $request->validate(
            [
                'employee_id' => ['required', 'exists:employees,id'],
                'periode_bulan' => ['required', 'integer', 'between:1,12'],
                'periode_tahun' => [
                    'required',
                    'integer',
                    'between:2020,2100',
                    Rule::unique('payrolls', 'periode_tahun')
                        ->where(fn ($query) => $query
                            ->where('employee_id', $request->input('employee_id'))
                            ->where('periode_bulan', $request->input('periode_bulan')))
                        ->ignore($payroll?->id),
                ],
                'gaji_pokok' => ['required', 'integer', 'min:0'],
                'tunjangan' => ['required', 'integer', 'min:0'],
                'bonus' => ['required', 'integer', 'min:0'],
                'lembur' => ['required', 'integer', 'min:0'],
                'potongan' => ['required', 'integer', 'min:0'],
                'status_pembayaran' => ['required', Rule::in(Payroll::statusPembayaranList())],
                'tanggal_bayar' => ['nullable', 'date'],
                'catatan' => ['nullable', 'string', 'max:500'],
            ],
            [
                'employee_id.required' => 'Pegawai wajib dipilih.',
                'employee_id.exists' => 'Data pegawai tidak ditemukan.',
                'periode_bulan.required' => 'Bulan periode wajib dipilih.',
                'periode_tahun.required' => 'Tahun periode wajib diisi.',
                'periode_tahun.unique' => 'Data gaji untuk pegawai dan periode bulan/tahun tersebut sudah ada.',
                'gaji_pokok.required' => 'Gaji pokok wajib diisi.',
                'status_pembayaran.required' => 'Status pembayaran wajib dipilih.',
            ]
        );

        $pendapatanKotor = (int) $validated['gaji_pokok']
            + (int) $validated['tunjangan']
            + (int) $validated['bonus']
            + (int) $validated['lembur'];

        if ((int) $validated['potongan'] > $pendapatanKotor) {
            back()
                ->withErrors(['potongan' => 'Potongan tidak boleh melebihi total pendapatan kotor pegawai.'])
                ->withInput()
                ->throwResponse();
        }

        $validated['total_gaji'] = Payroll::hitungTotal(
            (int) $validated['gaji_pokok'],
            (int) $validated['tunjangan'],
            (int) $validated['bonus'],
            (int) $validated['lembur'],
            (int) $validated['potongan']
        );

        if ($validated['status_pembayaran'] === 'Lunas' && empty($validated['tanggal_bayar'])) {
            $validated['tanggal_bayar'] = Carbon::now()->toDateString();
        }

        if ($validated['status_pembayaran'] === 'Belum Dibayar') {
            $validated['tanggal_bayar'] = null;
        }

        return $validated;
    }

    /**
     * Daftar tahun yang tersedia untuk filter dropdown.
     *
     * @return list<int>
     */
    private function availableYears(): array
    {
        $currentYear = Carbon::now()->year;
        $dbYears = Payroll::query()->distinct()->pluck('periode_tahun')->map(fn ($y) => (int) $y)->all();
        $years = array_unique(array_merge([$currentYear - 1, $currentYear, $currentYear + 1], $dbYears));
        rsort($years);

        return array_values($years);
    }
}
