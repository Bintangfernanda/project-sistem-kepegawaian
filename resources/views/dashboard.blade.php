@extends('layouts.app')

@section('title', 'Dashboard - SIMPEG & Payroll')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Pegawai</div>
        <div class="stat-value">{{ $totalPegawai }}</div>
        <div class="stat-sub">{{ $pegawaiAktif }} pegawai berstatus aktif</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Penggajian {{ $namaBulanIni }} {{ $tahunIni }}</div>
        <div class="stat-value">Rp {{ number_format($totalPengeluaranBulanIni, 0, ',', '.') }}</div>
        <div class="stat-sub">Total gaji bersih periode berjalan</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Slip Gaji Lunas</div>
        <div class="stat-value" style="color:var(--success);">{{ $jumlahLunasBulanIni }}</div>
        <div class="stat-sub">Periode {{ $namaBulanIni }} {{ $tahunIni }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Menunggu Pembayaran</div>
        <div class="stat-value" style="color:var(--warning);">{{ $jumlahBelumDibayar }}</div>
        <div class="stat-sub">Slip belum dibayar bulan ini</div>
    </div>
</div>

<div class="card">
    <div class="card-body" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div>
            <strong>Aksi Cepat Pengelolaan</strong>
            <div class="text-muted" style="font-size:13px;">Tambah pegawai baru, catat penggajian, atau cetak laporan rekapitulasi.</div>
        </div>
        <div class="actions-row">
            <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Tambah Pegawai</a>
            <a href="{{ route('payrolls.create') }}" class="btn btn-success">+ Input Gaji</a>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">Lihat Laporan</a>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Distribusi Pegawai per Departemen</h3>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">Semua Pegawai</a>
        </div>
        <div class="card-body">
            @if ($rekapDepartemen->isEmpty())
                <p class="text-muted">Belum ada data pegawai.</p>
            @else
                <div style="display:flex; flex-direction:column; gap:14px;">
                    @foreach ($rekapDepartemen as $row)
                        @php
                            $persen = $totalPegawai > 0 ? round(($row->jumlah_pegawai / $totalPegawai) * 100) : 0;
                        @endphp
                        <div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                                <strong>{{ $row->departemen }}</strong>
                                <span class="text-muted">{{ $row->jumlah_pegawai }} orang ({{ $row->pegawai_aktif }} aktif)</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $persen }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Transaksi Gaji Terbaru</h3>
            <a href="{{ route('payrolls.index') }}" class="btn btn-secondary btn-sm">Semua Penggajian</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Pegawai</th>
                        <th>Periode</th>
                        <th class="text-right">Total Gaji</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gajiTerbaru as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->employee->nama }}</strong><br>
                                <span class="text-muted" style="font-size:12px;">{{ $item->employee->departemen }}</span>
                            </td>
                            <td>{{ $item->namaBulan() }} {{ $item->periode_tahun }}</td>
                            <td class="text-right font-mono">Rp {{ number_format($item->total_gaji, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $item->status_pembayaran === 'Lunas' ? 'badge-success' : 'badge-warning' }}">
                                    {{ $item->status_pembayaran }}
                                </span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('payrolls.slip', $item) }}" class="btn btn-secondary btn-sm">Slip</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data penggajian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
