@extends('layouts.app')

@section('title', 'Data Pegawai - SIMPEG & Payroll')
@section('page_title', 'Data Pegawai')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Pegawai</h3>
        <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Tambah Pegawai</a>
    </div>

    <div class="card-body">
        <form action="{{ route('employees.index') }}" method="GET" class="filter-bar">
            <div class="filter-item grow">
                <label class="form-label" for="search">Cari Pegawai</label>
                <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nama, NIP, jabatan, atau email...">
            </div>

            <div class="filter-item">
                <label class="form-label" for="departemen">Departemen</label>
                <select id="departemen" name="departemen" class="form-control">
                    <option value="">Semua Departemen</option>
                    @foreach ($departemenList as $dept)
                        <option value="{{ $dept }}" {{ request('departemen') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <label class="form-label" for="status_kepegawaian">Status Kerja</label>
                <select id="status_kepegawaian" name="status_kepegawaian" class="form-control">
                    <option value="">Semua Status</option>
                    @foreach ($statusList as $status)
                        <option value="{{ $status }}" {{ request('status_kepegawaian') === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <label class="form-label" for="aktif">Keaktifan</label>
                <select id="aktif" name="aktif" class="form-control">
                    <option value="">Semua</option>
                    <option value="1" {{ request('aktif') === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('aktif') === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="actions-row">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>NIP</th>
                        <th>Nama &amp; Email</th>
                        <th>Jabatan</th>
                        <th>Departemen</th>
                        <th>Status</th>
                        <th class="text-right">Gaji Pokok Acuan</th>
                        <th>Keaktifan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td class="font-mono">{{ $employee->nip }}</td>
                            <td>
                                <strong>{{ $employee->nama }}</strong><br>
                                <span class="text-muted" style="font-size:12px;">{{ $employee->email }}</span>
                            </td>
                            <td>{{ $employee->jabatan }}</td>
                            <td>{{ $employee->departemen }}</td>
                            <td>
                                <span class="badge badge-info">{{ $employee->status_kepegawaian }}</span>
                            </td>
                            <td class="text-right font-mono">Rp {{ number_format($employee->gaji_pokok_default, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $employee->aktif ? 'badge-success' : 'badge-muted' }}">
                                    {{ $employee->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-right">
                                <div class="actions-row" style="justify-content:flex-end;">
                                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary btn-sm">Edit</a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Hapus pegawai {{ $employee->nama }} beserta seluruh riwayat gajinya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Tidak ada data pegawai yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.pagination', ['paginator' => $employees])
    </div>
</div>
@endsection
