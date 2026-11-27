<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan statistik pegawai dan penggajian.
     */
    public function index(): View
    {
        $now = Carbon::now();
        $bulanIni = $now->month;
        $tahunIni = $now->year;

        $totalPegawai = Employee::count();
        $pegawaiAktif = Employee::where('aktif', true)->count();

        $gajiBulanIni = Payroll::where('periode_bulan', $bulanIni)
            ->where('periode_tahun', $tahunIni);

        $totalPengeluaranBulanIni = (clone $gajiBulanIni)->sum('total_gaji');
        $jumlahLunasBulanIni = (clone $gajiBulanIni)->where('status_pembayaran', 'Lunas')->count();
        $jumlahBelumDibayar = (clone $gajiBulanIni)->where('status_pembayaran', 'Belum Dibayar')->count();

        $rekapDepartemen = Employee::query()
            ->selectRaw('departemen, COUNT(*) as jumlah_pegawai, SUM(CASE WHEN aktif = true THEN 1 ELSE 0 END) as pegawai_aktif')
            ->groupBy('departemen')
            ->orderByDesc('jumlah_pegawai')
            ->get();

        $gajiTerbaru = Payroll::with('employee')
            ->orderByDesc('periode_tahun')
            ->orderByDesc('periode_bulan')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $namaBulanIni = Payroll::daftarBulan()[$bulanIni] ?? (string) $bulanIni;

        return view('dashboard', compact(
            'totalPegawai',
            'pegawaiAktif',
            'totalPengeluaranBulanIni',
            'jumlahLunasBulanIni',
            'jumlahBelumDibayar',
            'rekapDepartemen',
            'gajiTerbaru',
            'namaBulanIni',
            'tahunIni'
        ));
    }
}
