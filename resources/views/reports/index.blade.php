@extends('layouts.app')

@section('title', 'Laporan Penggajian & Pegawai - SIMPEG & Payroll')
@section('page_title', 'Laporan Penggajian & Kepegawaian')

@section('content')
@php
    $periodeLabel = ($filters['bulan'] ? ($daftarBulan[$filters['bulan']] ?? $filters['bulan']).' ' : 'Semua Bulan ').$filters['tahun'];
@endphp

<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Filter Laporan</h3>
            <span class="text-muted" style="font-size:12px;">Periode aktif: <strong>{{ $periodeLabel }}</strong></span>
        </div>
        <div class="actions-row">
            <a href="{{ route('reports.print', request()->query()) }}" target="_blank" class="btn btn-primary">Cetak / Simpan PDF</a>
            <a href="{{ route('reports.export-csv', request()->query()) }}" class="btn btn-success">Export CSV Gaji</a>
            <a href="{{ route('reports.export-employees-csv') }}" class="btn btn-secondary">Export CSV Pegawai</a>
        </div>
    </div>

    <div class="card-body">
        <form action="{{ route('reports.index') }}" method="GET" class="filter-bar" style="margin-bottom:0;">
            <div class="filter-item">
                <label class="form-label" for="bulan">Bulan</label>
                <select id="bulan" name="bulan" class="form-control">
                    <option value="">Semua Bulan</option>
                    @foreach ($daftarBulan as $num => $nama)
                        <option value="{{ $num }}" {{ (int) ($filters['bulan'] ?? 0) === $num ? 'selected' : '' }}>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <label class="form-label" for="tahun">Tahun</label>
                <select id="tahun" name="tahun" class="form-control">
                    @foreach ($tahunList as $yr)
                        <option value="{{ $yr }}" {{ (int) $filters['tahun'] === $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <label class="form-label" for="departemen">Departemen</label>
                <select id="departemen" name="departemen" class="form-control">
                    <option value="">Semua Departemen</option>
                    @foreach ($departemenList as $dept)
                        <option value="{{ $dept }}" {{ ($filters['departemen'] ?? '') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <label class="form-label" for="status_pembayaran">Status Pembayaran</label>
                <select id="status_pembayaran" name="status_pembayaran" class="form-control">
                    <option value="">Semua Status</option>
                    @foreach ($statusList as $status)
                        <option value="{{ $status }}" {{ ($filters['status_pembayaran'] ?? '') === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="actions-row">
                <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Jumlah Slip Gaji</div>
        <div class="stat-value">{{ $summary['jumlah_slip'] }}</div>
        <div class="stat-sub">Periode {{ $periodeLabel }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Total Gaji Pokok</div>
        <div class="stat-value" style="font-size:20px;">Rp {{ number_format($summary['total_gaji_pokok'], 0, ',', '.') }}</div>
        <div class="stat-sub">Tambahan: Rp {{ number_format($summary['total_tunjangan'], 0, ',', '.') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Total Potongan</div>
        <div class="stat-value" style="font-size:20px; color:var(--danger);">Rp {{ number_format($summary['total_potongan'], 0, ',', '.') }}</div>
        <div class="stat-sub">Akumulasi potongan periode ini</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Total Gaji Bersih</div>
        <div class="stat-value" style="font-size:20px; color:var(--primary);">Rp {{ number_format($summary['total_gaji_bersih'], 0, ',', '.') }}</div>
        <div class="stat-sub">
            Lunas: Rp {{ number_format($summary['total_lunas'], 0, ',', '.') }} |
            Belum: Rp {{ number_format($summary['total_belum_dibayar'], 0, ',', '.') }}
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Rekapitulasi Gaji per Departemen ({{ $periodeLabel }})</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Departemen</th>
                    <th class="text-center">Jumlah Slip</th>
                    <th class="text-right">Total Gaji Pokok</th>
                    <th class="text-right">Tunjangan + Bonus + Lembur</th>
                    <th class="text-right">Total Potongan</th>
                    <th class="text-right">Total Gaji Bersih</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekapDepartemen as $dept)
                    <tr>
                        <td><strong>{{ $dept['departemen'] }}</strong></td>
                        <td class="text-center">{{ $dept['jumlah_slip'] }}</td>
                        <td class="text-right font-mono">Rp {{ number_format($dept['total_pokok'], 0, ',', '.') }}</td>
                        <td class="text-right font-mono">Rp {{ number_format($dept['total_tambahan'], 0, ',', '.') }}</td>
                        <td class="text-right font-mono text-muted">Rp {{ number_format($dept['total_potongan'], 0, ',', '.') }}</td>
                        <td class="text-right font-mono"><strong>Rp {{ number_format($dept['total_bersih'], 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data penggajian pada filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Rincian Laporan Penggajian</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama Pegawai</th>
                    <th>Departemen</th>
                    <th>Periode</th>
                    <th class="text-right">Gaji Pokok</th>
                    <th class="text-right">Tunjangan</th>
                    <th class="text-right">Bonus &amp; Lembur</th>
                    <th class="text-right">Potongan</th>
                    <th class="text-right">Total Bersih</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payrolls as $item)
                    <tr>
                        <td class="font-mono">{{ $item->employee->nip }}</td>
                        <td>
                            <strong>{{ $item->employee->nama }}</strong><br>
                            <span class="text-muted" style="font-size:12px;">{{ $item->employee->jabatan }}</span>
                        </td>
                        <td>{{ $item->employee->departemen }}</td>
                        <td>{{ $item->namaBulan() }} {{ $item->periode_tahun }}</td>
                        <td class="text-right font-mono">Rp {{ number_format($item->gaji_pokok, 0, ',', '.') }}</td>
                        <td class="text-right font-mono">Rp {{ number_format($item->tunjangan, 0, ',', '.') }}</td>
                        <td class="text-right font-mono">Rp {{ number_format($item->bonus + $item->lembur, 0, ',', '.') }}</td>
                        <td class="text-right font-mono text-muted">Rp {{ number_format($item->potongan, 0, ',', '.') }}</td>
                        <td class="text-right font-mono"><strong>Rp {{ number_format($item->total_gaji, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="badge {{ $item->status_pembayaran === 'Lunas' ? 'badge-success' : 'badge-warning' }}">
                                {{ $item->status_pembayaran }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">Tidak ada rincian penggajian untuk ditampilkan.</td>
                    </tr>
                @endforelse
            </tbody>
            @if ($payrolls->isNotEmpty())
                <tfoot>
                    <tr style="background:#f8fafc; font-weight:700;">
                        <td colspan="4">TOTAL KESELURUHAN</td>
                        <td class="text-right font-mono">Rp {{ number_format($summary['total_gaji_pokok'], 0, ',', '.') }}</td>
                        <td class="text-right font-mono">Rp {{ number_format($payrolls->sum('tunjangan'), 0, ',', '.') }}</td>
                        <td class="text-right font-mono">Rp {{ number_format($payrolls->sum('bonus') + $payrolls->sum('lembur'), 0, ',', '.') }}</td>
                        <td class="text-right font-mono">Rp {{ number_format($summary['total_potongan'], 0, ',', '.') }}</td>
                        <td class="text-right font-mono">Rp {{ number_format($summary['total_gaji_bersih'], 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Laporan Ringkas Data Pegawai ({{ $employees->count() }} Orang)</h3>
        <a href="{{ route('reports.export-employees-csv') }}" class="btn btn-secondary btn-sm">Unduh CSV Pegawai</a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Departemen</th>
                    <th>Status Kerja</th>
                    <th>Tanggal Masuk</th>
                    <th>Keaktifan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $emp)
                    <tr>
                        <td class="font-mono">{{ $emp->nip }}</td>
                        <td><strong>{{ $emp->nama }}</strong></td>
                        <td>{{ $emp->jabatan }}</td>
                        <td>{{ $emp->departemen }}</td>
                        <td>{{ $emp->status_kepegawaian }}</td>
                        <td>{{ $emp->tanggal_masuk->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge {{ $emp->aktif ? 'badge-success' : 'badge-muted' }}">
                                {{ $emp->aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data pegawai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
