<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use app\Models\User;

class Employee extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nip',
        'nama',
        'email',
        'telepon',
        'jabatan',
        'departemen',
        'status_kepegawaian',
        'tanggal_masuk',
        'gaji_pokok_default',
        'tunjangan_default',
        'alamat',
        'aktif',
    ];

    /**
     * Konversi tipe atribut otomatis.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'gaji_pokok_default' => 'integer',
            'tunjangan_default' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    /**
     * Daftar departemen standar yang tersedia.
     *
     * @return list<string>
     */
    public static function departemenList(): array
    {
        return ['IT', 'Keuangan', 'SDM', 'Operasional', 'Pemasaran', 'Umum'];
    }

    /**
     * Daftar status kepegawaian yang tersedia.
     *
     * @return list<string>
     */
    public static function statusList(): array
    {
        return ['Tetap', 'Kontrak', 'Magang'];
    }

    /**
     * Relasi ke data penggajian pegawai.
     */
    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}
