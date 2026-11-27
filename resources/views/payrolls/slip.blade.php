@extends('layouts.app')

@section('title', 'Slip Gaji - ' . $payroll->employee->nama)
@section('page_title', 'Slip Gaji Pegawai')

@section('content')
<div class="actions-row no-print" style="margin-bottom:16px;">
    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
    <a href="{{ route('payrolls.edit', $payroll) }}" class="btn btn-secondary">Edit Gaji</a>
    <a href="{{ route('payrolls.index') }}" class="btn btn-secondary">Kembali ke Penggajian</a>
</div>

<div class="card" style="max-width:780px; margin:0 auto;">
    <div class="card-body" style="padding:32px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; border-bottom:2px solid #0f172a; padding-bottom:16px; margin-bottom:20px;">
            <div>
                <h2 style="margin:0; font-size:20px;">SLIP GAJI PEGAWAI</h2>
                <div class="text-muted">PT Nusantara Digital Sejahtera</div>
            </div>
            <div style="text-align:right;">
                <div><strong>Periode: {{ $payroll->namaBulan() }} {{ $payroll->periode_tahun }}</strong></div>
                <div class="text-muted font-mono" style="font-size:12px;">No. Slip: SLP-{{ str_pad((string) $payroll->id, 5, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <div class="form-grid" style="margin-bottom:20px;">
            <div>
                <div class="text-muted" style="font-size:12px;">Nama Pegawai</div>
                <strong>{{ $payroll->employee->nama }}</strong>
            </div>
            <div>
                <div class="text-muted" style="font-size:12px;">NIP</div>
                <strong class="font-mono">{{ $payroll->employee->nip }}</strong>
            </div>
            <div>
                <div class="text-muted" style="font-size:12px;">Jabatan / Departemen</div>
                <div>{{ $payroll->employee->jabatan }} — {{ $payroll->employee->departemen }}</div>
            </div>
            <div>
                <div class="text-muted" style="font-size:12px;">Status Pembayaran</div>
                <div>
                    <strong>{{ $payroll->status_pembayaran }}</strong>
                    @if ($payroll->tanggal_bayar)
                        ({{ $payroll->tanggal_bayar->format('d/m/Y') }})
                    @endif
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Komponen Gaji</th>
                    <th class="text-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Gaji Pokok</td>
                    <td class="text-right font-mono">Rp {{ number_format($payroll->gaji_pokok, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Tunjangan Tetap</td>
                    <td class="text-right font-mono">Rp {{ number_format($payroll->tunjangan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Bonus</td>
                    <td class="text-right font-mono">Rp {{ number_format($payroll->bonus, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Uang Lembur</td>
                    <td class="text-right font-mono">Rp {{ number_format($payroll->lembur, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Potongan (BPJS / Pajak / Lainnya)</td>
                    <td class="text-right font-mono" style="color:var(--danger);">- Rp {{ number_format($payroll->potongan, 0, ',', '.') }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr style="background:#f8fafc;">
                    <th style="font-size:14px; color:var(--text);">Total Gaji Bersih Diterima</th>
                    <th class="text-right font-mono" style="font-size:16px; color:var(--text);">Rp {{ number_format($payroll->total_gaji, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>

        @if ($payroll->catatan)
            <div style="margin-top:16px; font-size:13px;">
                <strong>Catatan:</strong> {{ $payroll->catatan }}
            </div>
        @endif

        <div style="display:flex; justify-content:space-between; margin-top:42px; text-align:center;">
            <div style="width:200px;">
                <div class="text-muted">Penerima,</div>
                <div style="height:56px;"></div>
                <strong>{{ $payroll->employee->nama }}</strong>
            </div>
            <div style="width:200px;">
                <div class="text-muted">Disetujui Oleh HR &amp; Keuangan,</div>
                <div style="height:56px;"></div>
                <strong>Bagian Keuangan</strong>
            </div>
        </div>
    </div>
</div>
@endsection
