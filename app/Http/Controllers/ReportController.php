<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Menampilkan halaman laporan penggajian dan rekap kepegawaian.
     */
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $payrolls = $this->buildReportQuery($filters)->get();
        $summary = $this->computeSummary($payrolls);
        $rekapDepartemen = $this->groupByDepartemen($payrolls);
        $employees = Employee::orderBy('departemen')->orderBy('nama')->get();

        return view('reports.index', [
            'payrolls' => $payrolls,
            'summary' => $summary,
            'rekapDepartemen' => $rekapDepartemen,
            'employees' => $employees,
            'filters' => $filters,
            'daftarBulan' => Payroll::daftarBulan(),
            'departemenList' => Employee::departemenList(),
            'statusList' => Payroll::statusPembayaranList(),
            'tahunList' => $this->availableYears(),
        ]);
    }

    /**
     * Menampilkan versi halaman cetak laporan resmi (Print / Save as PDF).
     */
    public function print(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $payrolls = $this->buildReportQuery($filters)->get();
        $summary = $this->computeSummary($payrolls);
        $rekapDepartemen = $this->groupByDepartemen($payrolls);

        return view('reports.print', [
            'payrolls' => $payrolls,
            'summary' => $summary,
            'rekapDepartemen' => $rekapDepartemen,
            'filters' => $filters,
            'daftarBulan' => Payroll::daftarBulan(),
            'printedAt' => Carbon::now(),
        ]);
    }

    /**
     * Mengekspor laporan penggajian sesuai filter aktif ke file CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $filters = $this->extractFilters($request);
        $payrolls = $this->buildReportQuery($filters)->get();
        $daftarBulan = Payroll::daftarBulan();

        $filename = 'laporan-gaji-'.$filters['tahun'].($filters['bulan'] ? '-'.str_pad((string) $filters['bulan'], 2, '0', STR_PAD_LEFT) : '-semua-bulan').'.csv';

        return response()->streamDownload(function () use ($payrolls, $daftarBulan) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membuka karakter Indonesia dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'NIP',
                'Nama Pegawai',
                'Jabatan',
                'Departemen',
                'Periode',
                'Gaji Pokok',
                'Tunjangan',
                'Bonus',
                'Lembur',
                'Potongan',
                'Total Gaji Bersih',
                'Status Pembayaran',
                'Tanggal Bayar',
            ], ';');

            foreach ($payrolls as $item) {
                fputcsv($handle, [
                    $item->employee->nip,
                    $item->employee->nama,
                    $item->employee->jabatan,
                    $item->employee->departemen,
                    ($daftarBulan[$item->periode_bulan] ?? $item->periode_bulan).' '.$item->periode_tahun,
                    $item->gaji_pokok,
                    $item->tunjangan,
                    $item->bonus,
                    $item->lembur,
                    $item->potongan,
                    $item->total_gaji,
                    $item->status_pembayaran,
                    $item->tanggal_bayar ? $item->tanggal_bayar->format('Y-m-d') : '-',
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Mengekspor seluruh data master pegawai ke file CSV.
     */
    public function exportEmployeesCsv(): StreamedResponse
    {
        $employees = Employee::orderBy('departemen')->orderBy('nama')->get();

        return response()->streamDownload(function () use ($employees) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'NIP',
                'Nama Pegawai',
                'Email',
                'Telepon',
                'Jabatan',
                'Departemen',
                'Status Kepegawaian',
                'Tanggal Masuk',
                'Gaji Pokok Acuan',
                'Tunjangan Acuan',
                'Status Aktif',
            ], ';');

            foreach ($employees as $emp) {
                fputcsv($handle, [
                    $emp->nip,
                    $emp->nama,
                    $emp->email,
                    $emp->telepon ?? '-',
                    $emp->jabatan,
                    $emp->departemen,
                    $emp->status_kepegawaian,
                    $emp->tanggal_masuk->format('Y-m-d'),
                    $emp->gaji_pokok_default,
                    $emp->tunjangan_default,
                    $emp->aktif ? 'Aktif' : 'Nonaktif',
                ], ';');
            }

            fclose($handle);
        }, 'laporan-data-pegawai-'.Carbon::now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Mengambil parameter filter laporan dengan nilai bawaan tahun berjalan.
     *
     * @return array{bulan: int|null, tahun: int, departemen: string|null, status_pembayaran: string|null}
     */
    private function extractFilters(Request $request): array
    {
        return [
            'bulan' => $request->filled('bulan') ? $request->integer('bulan') : null,
            'tahun' => $request->filled('tahun') ? $request->integer('tahun') : Carbon::now()->year,
            'departemen' => $request->filled('departemen') ? (string) $request->input('departemen') : null,
            'status_pembayaran' => $request->filled('status_pembayaran') ? (string) $request->input('status_pembayaran') : null,
        ];
    }

    /**
     * Membangun query laporan berdasarkan filter yang dipilih.
     *
     * @param  array{bulan: int|null, tahun: int, departemen: string|null, status_pembayaran: string|null}  $filters
     */
    private function buildReportQuery(array $filters): Builder
    {
        $query = Payroll::with('employee')
            ->where('periode_tahun', $filters['tahun']);

        if ($filters['bulan']) {
            $query->where('periode_bulan', $filters['bulan']);
        }

        if ($filters['departemen']) {
            $query->whereHas('employee', fn ($q) => $q->where('departemen', $filters['departemen']));
        }

        if ($filters['status_pembayaran']) {
            $query->where('status_pembayaran', $filters['status_pembayaran']);
        }

        return $query
            ->orderByDesc('periode_bulan')
            ->orderBy('employee_id');
    }

    /**
     * Menghitung ringkasan total komponen gaji dari hasil query laporan.
     *
     * @param  Collection<int, Payroll>  $payrolls
     * @return array<string, int>
     */
    private function computeSummary(Collection $payrolls): array
    {
        return [
            'jumlah_slip' => $payrolls->count(),
            'total_gaji_pokok' => $payrolls->sum('gaji_pokok'),
            'total_tunjangan' => $payrolls->sum(fn (Payroll $p) => $p->tunjangan + $p->bonus + $p->lembur),
            'total_potongan' => $payrolls->sum('potongan'),
            'total_gaji_bersih' => $payrolls->sum('total_gaji'),
            'total_lunas' => $payrolls->where('status_pembayaran', 'Lunas')->sum('total_gaji'),
            'total_belum_dibayar' => $payrolls->where('status_pembayaran', 'Belum Dibayar')->sum('total_gaji'),
        ];
    }

    /**
     * Mengelompokkan data penggajian per departemen untuk tabel rekapitulasi.
     *
     * @param  Collection<int, Payroll>  $payrolls
     * @return Collection<int, array<string, int|string>>
     */
    private function groupByDepartemen(Collection $payrolls): Collection
    {
        return $payrolls
            ->groupBy(fn (Payroll $p) => $p->employee->departemen)
            ->map(function (Collection $items, string $departemen) {
                return [
                    'departemen' => $departemen,
                    'jumlah_slip' => $items->count(),
                    'total_pokok' => $items->sum('gaji_pokok'),
                    'total_tambahan' => $items->sum(fn (Payroll $p) => $p->tunjangan + $p->bonus + $p->lembur),
                    'total_potongan' => $items->sum('potongan'),
                    'total_bersih' => $items->sum('total_gaji'),
                ];
            })
            ->sortByDesc('total_bersih')
            ->values();
    }

    /**
     * Daftar tahun yang tersedia untuk filter laporan.
     *
     * @return list<int>
     */
    private function availableYears(): array
    {
        $currentYear = Carbon::now()->year;
        $dbYears = Payroll::query()->distinct()->pluck('periode_tahun')->map(fn ($y) => (int) $y)->all();
        $years = array_unique(array_merge([$currentYear - 1, $currentYear], $dbYears));
        rsort($years);

        return array_values($years);
    }
}
