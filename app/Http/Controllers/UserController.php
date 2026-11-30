<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    private const ROLES = [
        'admin' => 'Admin',
        'hrd' => 'HRD',
        'pegawai' => 'Pegawai',
    ];

    /**
     * Menampilkan daftar akun pengguna.
     */
    public function index(Request $request): View
    {
        $query = User::with('employee');

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        $users = $query->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'roles' => self::ROLES,
        ]);
    }

    /**
     * Menyimpan akun baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'employee_id' => $validated['role'] == 'pegawai'
                ? $validated['employee_id']
                : null,
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil dibuat.');
    }

    /**
     * Menampilkan form tambah akun.
     */
    public function create(): View
    {
        $employees = Employee::where('aktif', true)
            ->whereDoesntHave('user')
            ->orderBy('nama')
            ->get();

        return view('users.create', [
            'employees' => $employees,
            'roles' => self::ROLES,
        ]);
    }

    /**
     * Menampilkan form edit akun.
     */
    public function edit(User $user): View
    {
        $employees = Employee::where(function (Builder $query) use ($user) {
            $query->where(function (Builder $available) {
                $available->where('aktif', true)
                    ->whereDoesntHave('user');
            })->orWhere('id', $user->employee_id);
        })
            ->orderBy('nama')
            ->get();

        return view('users.edit', [
            'user' => $user,
            'employees' => $employees,
            'roles' => self::ROLES,
        ]);
    }

    /**
     * Memperbarui akun pengguna.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateUser($request, $user);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'employee_id' => $validated['role'] == 'pegawai'
                ? $validated['employee_id']
                : null,
        ];

        // Password hanya diperbarui jika diisi.
        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus akun pengguna.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->getAuthIdentifier() === $user->getAuthIdentifier()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus satu-satunya akun admin.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }

    /**
     * Validasi data akun pengguna.
     */
    private function validateUser(Request $request, ?User $user = null): array
    {
        $emailRule = Rule::unique('users', 'email');
        $employeeRule = Rule::unique('users', 'employee_id');

        if ($user) {
            $emailRule->ignore($user->id);
            $employeeRule->ignore($user->id);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', $emailRule],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            'employee_id' => [
                'nullable',
                'required_if:role,pegawai',
                'integer',
                Rule::exists('employees', 'id')->where('aktif', true),
                $employeeRule,
            ],
            'password' => $user
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }
}