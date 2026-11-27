@extends('layouts.app')

@section('title', 'Penggajian - SIMPEG & Payroll')
@section('page_title', 'Data Penggajian Pegawai')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Generate Gaji Otomatis Bulanan</h3>
            <span class="text-muted" style="font-size:12px;">Buat slip gaji otomatis untuk seluruh pegawai aktif yang belum tercatat pada periode dipilih.</span>
        </div>
        <form action="{{ route('payrolls.generate-batch') }}" method="POST" class="actions-row">
            @csrf
            <select name="periode_bulan" class="form-control" style="width:auto;">
                @foreach ($daftarBulan as $num => $nama)
                    <option value="{{ $num }}" {{ (int) request('bulan', now()->month) === $num ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
            <select name="periode_tahun" class="form-control" style="width:auto;">
                @foreach ($tahunList as $yr)
                    <option value="{{ $yr }}" {{ (int) request('tahun', now()->year) === $yr ? 'selected' : '' }}>{{ $yr }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-success">Generate Gaji Massal</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Daftar Slip Gaji</h3>
            <span class="text-muted" style="font-size:12px;">
                Total gaji sesuai filter: <strong class="font-mono" style="color:var(--text);">Rp {{ number_format($totalNominalFilter, 0, ',', '.') }}</strong>
            </span>
        </div>
        <a href="{{ route('payrolls.create') }}" class="btn btn-primary">+ Input Gaji Manual</a>
    </div>

    <div class="card-body">
        <form action="{{ route('payrolls.index') }}" method="GET" class="filter-bar">
            <div class="filter-item grow">
                <label class="form-label" for="search">Cari Pegawai</label>
                <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nama atau NIP pegawai...">
            </div>

            <div class="filter-item">
                <label class="form-label" for="bulan">Bulan</label>
                <select id="bulan" name="bulan" class="form-control">
                    <option value="">Semua Bulan</option>
                    @foreach ($daftarBulan as $num => $nama)
                        <option value="{{ $num }}" {{ request('bulan') == $num ? 'selected' : '' }}>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <label class="form-label" for="tahun">Tahun</label>
                <select id="tahun" name="tahun" class="form-control">
                    <option value="">Semua Tahun</option>
                    @foreach ($tahunList as $yr)
                        <option value="{{ $yr }}" {{ request('tahun') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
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
                <label class="form-label" for="status_pembayaran">Status</label>
                <select id="status_pembayaran" name="status_pembayaran" class="form-control">
                    <option value="">Semua Status</option>
                    @foreach ($statusList as $status)
                        <option value="{{ $status }}" {{ request('status_pembayaran') === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="actions-row">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('payrolls.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Pegawai</th>
                        <th>Departemen</th>
                        <th class="text-right">Gaji Pokok</th>
                        <th class="text-right">Tambahan</th>
                        <th class="text-right">Potongan</th>
                        <th class="text-right">Total Gaji</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payrolls as $payroll)
                        <tr>
                            <td><strong>{{ $payroll->namaBulan() }} {{ $payroll->periode_tahun }}</strong></td>
                            <td>
                                <strong>{{ $payroll->employee->nama }}</strong><br>
                                <span class="text-muted font-mono" style="font-size:12px;">{{ $payroll->employee->nip }}</span>
                            </td>
                            <td>{{ $payroll->employee->departemen }}</td>
                            <td class="text-right font-mono">Rp {{ number_format($payroll->gaji_pokok, 0, ',', '.') }}</td>
                            <td class="text-right font-mono">Rp {{ number_format($payroll->tunjangan + $payroll->bonus + $payroll->lembur, 0, ',', '.') }}</td>
                            <td class="text-right font-mono text-muted">Rp {{ number_format($payroll->potongan, 0, ',', '.') }}</td>
                            <td class="text-right font-mono"><strong>Rp {{ number_format($payroll->total_gaji, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge {{ $payroll->status_pembayaran === 'Lunas' ? 'badge-success' : 'badge-warning' }}">
                                    {{ $payroll->status_pembayaran }}
                                </span>
                            </td>
                            <td class="text-right">
                                <div class="actions-row" style="justify-content:flex-end;">
                                    <a href="{{ route('payrolls.slip', $payroll) }}" class="btn btn-secondary btn-sm">Slip</a>
                                    <a href="{{ route('payrolls.edit', $payroll) }}" class="btn btn-primary btn-sm">Edit</a>
                                    <form action="{{ route('payrolls.destroy', $payroll) }}" method="POST" onsubmit="return confirm('Hapus slip gaji ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada data penggajian yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.pagination', ['paginator' => $payrolls])
    </div>
</div>
@endsection
