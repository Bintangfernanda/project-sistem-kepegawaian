<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Penggajian</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body {
            background: #ffffff;
            padding: 28px;
        }
        .report-container {
            max-width: 1050px;
            margin: 0 auto;
        }
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }
        .report-header h1 {
            margin: 0;
            font-size: 20px;
        }
        @media print {
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>
@php
    $periodeLabel = ($filters['bulan'] ? ($daftarBulan[$filters['bulan']] ?? $filters['bulan']).' ' : 'Semua Bulan ').$filters['tahun'];
@endphp

<div class="report-container">
    <div class="actions-row no-print" style="margin-bottom:18px; justify-content:space-between;">
        <a href="{{ route('reports.index', request()->query()) }}" class="btn btn-secondary">Kembali ke Laporan</a>
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
    </div>

    <div class="report-header">
        <div>
            <h1>LAPORAN PENGGAJIAN PEGAWAI</h1>
            <div class="text-muted">PT Nusantara Digital Sejahtera — Sistem Informasi Kepegawaian</div>
        </div>
        <div style="text-align:right; font-size:13px;">
            <div><strong>Periode:</strong> {{ $periodeLabel }}</div>
            <div><strong>Departemen:</strong> {{ $filters['departemen'] ?? 'Semua Departemen' }}</div>
            <div><strong>Status:</strong> {{ $filters['status_pembayaran'] ?? 'Semua Status' }}</div>
            <div class="text-muted">Dicetak: {{ $printedAt->format('d/m/Y H:i') }} WIB</div>
        </div>
    </div>

    <div class="stats-grid" style="margin-bottom:18px;">
        <div class="stat-card">
            <div class="stat-label">Jumlah Slip</div>
            <div class="stat-value" style="font-size:18px;">{{ $summary['jumlah_slip'] }} Slip</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Gaji Pokok</div>
            <div class="stat-value" style="font-size:18px;">Rp {{ number_format($summary['total_gaji_pokok'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Tunjangan &amp; Bonus</div>
            <div class="stat-value" style="font-size:18px;">Rp {{ number_format($summary['total_tunjangan'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Gaji Bersih</div>
            <div class="stat-value" style="font-size:18px;">Rp {{ number_format($summary['total_gaji_bersih'], 0, ',', '.') }}</div>
        </div>
    </div>

    <h3 style="margin:18px 0 8px;">Rekapitulasi per Departemen</h3>
    <table style="margin-bottom:22px;">
        <thead>
            <tr>
                <th>Departemen</th>
                <th class="text-center">Jumlah Slip</th>
                <th class="text-right">Gaji Pokok</th>
                <th class="text-right">Tambahan</th>
                <th class="text-right">Potongan</th>
                <th class="text-right">Total Bersih</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekapDepartemen as $dept)
                <tr>
                    <td><strong>{{ $dept['departemen'] }}</strong></td>
                    <td class="text-center">{{ $dept['jumlah_slip'] }}</td>
                    <td class="text-right font-mono">Rp {{ number_format($dept['total_pokok'], 0, ',', '.') }}</td>
                    <td class="text-right font-mono">Rp {{ number_format($dept['total_tambahan'], 0, ',', '.') }}</td>
                    <td class="text-right font-mono">Rp {{ number_format($dept['total_potongan'], 0, ',', '.') }}</td>
                    <td class="text-right font-mono"><strong>Rp {{ number_format($dept['total_bersih'], 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3 style="margin:18px 0 8px;">Rincian Penggajian Pegawai</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Pegawai</th>
                <th>Departemen</th>
                <th>Periode</th>
                <th class="text-right">Gaji Pokok</th>
                <th class="text-right">Tunjangan</th>
                <th class="text-right">Bonus+Lembur</th>
                <th class="text-right">Potongan</th>
                <th class="text-right">Total Bersih</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payrolls as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td class="font-mono">{{ $item->employee->nip }}</td>
                    <td>{{ $item->employee->nama }}</td>
                    <td>{{ $item->employee->departemen }}</td>
                    <td>{{ $item->namaBulan() }} {{ $item->periode_tahun }}</td>
                    <td class="text-right font-mono">{{ number_format($item->gaji_pokok, 0, ',', '.') }}</td>
                    <td class="text-right font-mono">{{ number_format($item->tunjangan, 0, ',', '.') }}</td>
                    <td class="text-right font-mono">{{ number_format($item->bonus + $item->lembur, 0, ',', '.') }}</td>
                    <td class="text-right font-mono">{{ number_format($item->potongan, 0, ',', '.') }}</td>
                    <td class="text-right font-mono"><strong>{{ number_format($item->total_gaji, 0, ',', '.') }}</strong></td>
                    <td>{{ $item->status_pembayaran }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center text-muted">Tidak ada data penggajian untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($payrolls->isNotEmpty())
            <tfoot>
                <tr style="background:#f8fafc; font-weight:700;">
                    <td colspan="5">TOTAL</td>
                    <td class="text-right font-mono">{{ number_format($summary['total_gaji_pokok'], 0, ',', '.') }}</td>
                    <td class="text-right font-mono">{{ number_format($payrolls->sum('tunjangan'), 0, ',', '.') }}</td>
                    <td class="text-right font-mono">{{ number_format($payrolls->sum('bonus') + $payrolls->sum('lembur'), 0, ',', '.') }}</td>
                    <td class="text-right font-mono">{{ number_format($summary['total_potongan'], 0, ',', '.') }}</td>
                    <td class="text-right font-mono">Rp {{ number_format($summary['total_gaji_bersih'], 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div style="display:flex; justify-content:space-between; margin-top:44px; text-align:center;">
        <div style="width:220px;">
            <div class="text-muted">Disiapkan Oleh,</div>
            <div style="height:60px;"></div>
            <strong>Kepala Bagian SDM</strong>
        </div>
        <div style="width:220px;">
            <div class="text-muted">Disetujui Oleh,</div>
            <div style="height:60px;"></div>
            <strong>Direktur Keuangan</strong>
        </div>
    </div>
</div>
</body>
</html>
