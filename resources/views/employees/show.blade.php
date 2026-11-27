@extends('layouts.app')

@section('title', 'Detail Pegawai - SIMPEG & Payroll')
@section('page_title', 'Detail Pegawai')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">{{ $employee->nama }}</h3>
            <span class="text-muted font-mono" style="font-size:12px;">NIP: {{ $employee->nip }}</span>
        </div>
        <div class="actions-row">
            <a href="{{ route('payrolls.create', ['employee_id' => $employee->id]) }}" class="btn btn-success btn-sm">+ Input Gaji</a>
            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary btn-sm">Edit</a>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
    </div>

    <div class="card-body">
        <div class="form-grid">
            <div>
                <div class="text-muted" style="font-size:12px;">Jabatan &amp; Departemen</div>
                <strong>{{ $employee->jabatan }} ({{ $employee->departemen }})</strong>
            </div>
            <div>
                <div class="text-muted" style="font-size:12px;">Status Kepegawaian</div>
                <span class="badge badge-info">{{ $employee->status_kepegawaian }}</span>
                <span class="badge {{ $employee->aktif ? 'badge-success' : 'badge-muted' }}">
                    {{ $employee->aktif ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <div>
                <div class="text-muted" style="font-size:12px;">Email &amp; Telepon</div>
                <div>{{ $employee->email }}</div>
                <div class="text-muted">{{ $employee->telepon ?: '-' }}</div>
            </div>
            <div>
                <div class="text-muted" style="font-size:12px;">Tanggal Masuk</div>
                <strong>{{ $employee->tanggal_masuk->format('d/m/Y') }}</strong>
            </div>
            <div>
                <div class="text-muted" style="font-size:12px;">Gaji Pokok Acuan</div>
                <strong class="font-mono">Rp {{ number_format($employee->gaji_pokok_default, 0, ',', '.') }}</strong>
            </div>
            <div>
                <div class="text-muted" style="font-size:12px;">Tunjangan Acuan</div>
                <strong class="font-mono">Rp {{ number_format($employee->tunjangan_default, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div style="margin-top:14px;">
            <div class="text-muted" style="font-size:12px;">Alamat</div>
            <div>{{ $employee->alamat ?: '-' }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Riwayat Penggajian Pegawai</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Periode</th>
                    <th class="text-right">Gaji Pokok</th>
                    <th class="text-right">Tunjangan + Bonus + Lembur</th>
                    <th class="text-right">Potongan</th>
                    <th class="text-right">Total Bersih</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payrolls as $payroll)
                    <tr>
                        <td><strong>{{ $payroll->namaBulan() }} {{ $payroll->periode_tahun }}</strong></td>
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
                                <a href="{{ route('payrolls.slip', $payroll) }}" class="btn btn-secondary btn-sm">Slip Gaji</a>
                                <a href="{{ route('payrolls.edit', $payroll) }}" class="btn btn-primary btn-sm">Edit</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada riwayat gaji untuk pegawai ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
