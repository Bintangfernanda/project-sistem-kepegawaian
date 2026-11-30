@extends('layouts.app')

@section('title', 'Tambah Akun - SIMPEG & Payroll')
@section('page_title', 'Tambah Akun Pengguna')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Akun Pengguna Baru</h3>
        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
            Kembali
        </a>
    </div>

    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label class="form-label" for="name">Nama Pengguna</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama pengguna"
                        required
                    >
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        required
                    >
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="role">Role Pengguna</label>
                    <select
                        name="role"
                        id="role"
                        class="form-control"
                        onchange="toggleEmployeeField()"
                        required
                    >
                        <option value="">Pilih Role</option>

                        @foreach ($roles as $key => $label)
                            <option
                                value="{{ $key }}"
                                {{ old('role') === $key ? 'selected' : '' }}
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" id="employee-field">
                    <label class="form-label" for="employee_id">
                        Hubungkan Data Pegawai
                    </label>

                    <select
                        name="employee_id"
                        id="employee_id"
                        class="form-control"
                    >
                        <option value="">Pilih Pegawai</option>

                        @foreach ($employees as $employee)
                            <option
                                value="{{ $employee->id }}"
                                {{ old('employee_id') == $employee->id ? 'selected' : '' }}
                            >
                                {{ $employee->nama }} - {{ $employee->nip }}
                            </option>
                        @endforeach
                    </select>

                    @error('employee_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror

                    <span class="text-muted" style="font-size:12px;">
                        Wajib dipilih jika role adalah Pegawai.
                    </span>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">
                        Konfirmasi Password
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

            </div>

            <div class="actions-row" style="margin-top:16px;">
                <button type="submit" class="btn btn-primary">
                    Simpan Akun
                </button>

                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleEmployeeField() {
        const role = document.getElementById('role').value;
        const employeeField = document.getElementById('employee-field');
        const employeeSelect = document.getElementById('employee_id');

        const isEmployee = role === 'pegawai';

        employeeField.style.display = isEmployee ? 'flex' : 'none';
        employeeSelect.required = isEmployee;

        if (!isEmployee) {
            employeeSelect.value = '';
        }
    }

    document.addEventListener('DOMContentLoaded', toggleEmployeeField);
</script>
@endpush