@extends('layouts.app')

@section('title', 'Edit Akun - SIMPEG & Payroll')
@section('page_title', 'Edit Akun Pengguna')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Ubah Akun: {{ $user->name }}</h3>

        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
            Kembali
        </a>
    </div>

    <div class="card-body">
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label class="form-label" for="name">Nama Pengguna</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $user->name) }}"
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
                        value="{{ old('email', $user->email) }}"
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
                        @foreach ($roles as $key => $label)
                            <option
                                value="{{ $key }}"
                                {{ old('role', $user->role) === $key ? 'selected' : '' }}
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
                                {{ (string) old('employee_id', $user->employee_id) === (string) $employee->id ? 'selected' : '' }}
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
                    <label class="form-label" for="password">
                        Password Baru
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Kosongkan jika tidak ingin mengubah password"
                    >
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">
                        Konfirmasi Password Baru
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password baru"
                    >
                </div>

            </div>

            <div class="actions-row" style="margin-top:16px;">
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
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