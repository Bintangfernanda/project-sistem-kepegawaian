<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'employee_id',
        'periode_bulan',
        'periode_tahun',
        'gaji_pokok',
        'tunjangan',
        'bonus',
        'lembur',
        'potongan',
        'total_gaji',
        'status_pembayaran',
        'tanggal_bayar',
        'catatan',
    ];

    /**
     * Konversi tipe atribut otomatis.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'periode_bulan' => 'integer',
            'periode_tahun' => 'integer',
            'gaji_pokok' => 'integer',
            'tunjangan' => 'integer',
            'bonus' => 'integer',
            'lembur' => 'integer',
            'potongan' => 'integer',
            'total_gaji' => 'integer',
            'tanggal_bayar' => 'date',
        ];
    }

    /**
     * Daftar nama bulan dalam bahasa Indonesia.
     *
     * @return array<int, string>
     */
    public static function daftarBulan(): array
    {
        return [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
    }

    /**
     * Daftar status pembayaran gaji.
     *
     * @return list<string>
     */
    public static function statusPembayaranList(): array
    {
        return ['Lunas', 'Belum Dibayar'];
    }

    /**
     * Mengembalikan nama bulan untuk periode slip ini.
     */
    public function namaBulan(): string
    {
        return self::daftarBulan()[$this->periode_bulan] ?? (string) $this->periode_bulan;
    }

    /**
     * Menghitung total gaji bersih dari komponen pendapatan dan potongan.
     */
    public static function hitungTotal(
        int $gajiPokok,
        int $tunjangan,
        int $bonus,
        int $lembur,
        int $potongan,
    ): int {
        return max(0, $gajiPokok + $tunjangan + $bonus + $lembur - $potongan);
    }

    /**
     * Relasi ke data pegawai pemilik slip gaji.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
