<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Menampilkan daftar data pegawai dengan pencarian dan filter.
     */
    public function index(Request $request): View
    {
        $query = Employee::query();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($departemen = $request->input('departemen')) {
            $query->where('departemen', $departemen);
        }

        if ($status = $request->input('status_kepegawaian')) {
            $query->where('status_kepegawaian', $status);
        }

        if ($request->filled('aktif')) {
            $query->where('aktif', $request->boolean('aktif'));
        }

        $employees = $query->orderBy('nama')->paginate(10)->withQueryString();

        return view('employees.index', [
            'employees' => $employees,
            'departemenList' => Employee::departemenList(),
            'statusList' => Employee::statusList(),
        ]);
    }

    /**
     * Menampilkan form tambah pegawai baru.
     */
    public function create(): View
    {
        return view('employees.create', [
            'departemenList' => Employee::departemenList(),
            'statusList' => Employee::statusList(),
        ]);
    }

    /**
     * Menyimpan data pegawai baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEmployee($request);

        $employee = Employee::create($validated);

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', "Data pegawai {$employee->nama} berhasil ditambahkan.");
    }

    /**
     * Menampilkan detail pegawai beserta riwayat gajinya.
     */
    public function show(Employee $employee): View
    {
        $payrolls = $employee->payrolls()
            ->orderByDesc('periode_tahun')
            ->orderByDesc('periode_bulan')
            ->get();

        return view('employees.show', compact('employee', 'payrolls'));
    }

    /**
     * Menampilkan form edit data pegawai.
     */
    public function edit(Employee $employee): View
    {
        return view('employees.edit', [
            'employee' => $employee,
            'departemenList' => Employee::departemenList(),
            'statusList' => Employee::statusList(),
        ]);
    }

    /**
     * Memperbarui data pegawai yang sudah ada.
     */
    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $this->validateEmployee($request, $employee);

        $employee->update($validated);

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', "Data pegawai {$employee->nama} berhasil diperbarui.");
    }

    /**
     * Menghapus data pegawai beserta riwayat gajinya.
     */
    public function destroy(Employee $employee): RedirectResponse
    {
        $nama = $employee->nama;
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', "Data pegawai {$nama} berhasil dihapus.");
    }

    /**
     * Validasi input form pegawai untuk tambah maupun ubah data.
     *
     * @return array<string, mixed>
     */
    private function validateEmployee(Request $request, ?Employee $employee = null): array
    {
        $validated = $request->validate(
            [
                'nip' => ['required', 'string', 'max:30', Rule::unique('employees', 'nip')->ignore($employee?->id)],
                'nama' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:150', Rule::unique('employees', 'email')->ignore($employee?->id)],
                'telepon' => ['nullable', 'string', 'max:30'],
                'jabatan' => ['required', 'string', 'max:100'],
                'departemen' => ['required', 'string', 'max:80'],
                'status_kepegawaian' => ['required', Rule::in(Employee::statusList())],
                'tanggal_masuk' => ['required', 'date'],
                'gaji_pokok_default' => ['required', 'integer', 'min:0'],
                'tunjangan_default' => ['required', 'integer', 'min:0'],
                'alamat' => ['nullable', 'string', 'max:500'],
            ],
            [
                'nip.required' => 'NIP wajib diisi.',
                'nip.unique' => 'NIP sudah terdaftar pada pegawai lain.',
                'nama.required' => 'Nama lengkap pegawai wajib diisi.',
                'email.required' => 'Email pegawai wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah digunakan oleh pegawai lain.',
                'jabatan.required' => 'Jabatan wajib diisi.',
                'departemen.required' => 'Departemen wajib dipilih.',
                'status_kepegawaian.required' => 'Status kepegawaian wajib dipilih.',
                'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
                'gaji_pokok_default.required' => 'Gaji pokok acuan wajib diisi.',
                'gaji_pokok_default.min' => 'Gaji pokok tidak boleh negatif.',
                'tunjangan_default.required' => 'Tunjangan acuan wajib diisi.',
                'tunjangan_default.min' => 'Tunjangan tidak boleh negatif.',
            ]
        );

        $validated['aktif'] = $request->boolean('aktif');

        return $validated;
    }
}
