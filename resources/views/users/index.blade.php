@extends('layouts.app')

@section('title', 'Manajemen Akun - SIMPEG & Payroll')
@section('page_title', 'Manajemen Akun Pengguna')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Daftar Akun Pengguna</h3>
            <span class="text-muted" style="font-size:12px;">
                Kelola akun Admin, HR, dan Pegawai.
            </span>
        </div>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            + Tambah Akun
        </a>
    </div>

    <div class="card-body">

        {{-- Filter pencarian --}}
        <form action="{{ route('users.index') }}" method="GET" class="filter-bar">

            <div class="filter-item grow">
                <label class="form-label" for="search">Cari Pengguna</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    class="form-control"
                    value="{{ request('search') }}"
                    placeholder="Nama atau email..."
                >
            </div>

            <div class="filter-item">
                <label class="form-label" for="role">Role</label>
                <select id="role" name="role" class="form-control">
                    <option value="">Semua Role</option>

                    @foreach ($roles as $key => $label)
                        <option value="{{ $key }}"
                            {{ request('role') === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="actions-row">
                <button type="submit" class="btn btn-primary">
                    Filter
                </button>

                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </form>

        {{-- Tabel akun --}}
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Data Pegawai</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <strong>{{ $user->name }}</strong>

                                @if (auth()->id() === $user->id)
                                    <br>
                                    <span class="text-muted" style="font-size:12px;">
                                        Akun Anda
                                    </span>
                                @endif
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                @php
                                    $roleClass = match ($user->role) {
                                        'admin' => 'badge-danger',
                                        'hr' => 'badge-info',
                                        'pegawai' => 'badge-success',
                                        default => 'badge-muted',
                                    };
                                @endphp

                                <span class="badge {{ $roleClass }}">
                                    {{ $roles[$user->role] ?? ucfirst($user->role) }}
                                </span>
                            </td>

                            <td>
                                @if ($user->employee)
                                    <strong>{{ $user->employee->nama }}</strong>
                                    <br>
                                    <span class="text-muted" style="font-size:12px;">
                                        {{ $user->employee->nip }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td class="text-right">
                                <div class="actions-row" style="justify-content:flex-end;">

                                    <a href="{{ route('users.edit', $user) }}"
                                       class="btn btn-primary btn-sm">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('users.destroy', $user) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun {{ $user->name }}?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            {{ auth()->id() === $user->id ? 'disabled' : '' }}
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada akun pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.pagination', ['paginator' => $users])

    </div>
</div>
@endsection