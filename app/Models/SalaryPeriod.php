<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryPeriod extends Model
{
    public const BULAN = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    protected $fillable = [
        'bulan', 'tahun', 'gaji', 'sisa_bawaan', 'alokasi_pokok',
        'alokasi_tabungan', 'alokasi_darurat', 'alokasi_lainnya',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function label(): string
    {
        return self::BULAN[$this->bulan] . ' ' . $this->tahun;
    }

    // sisa dari periode terakhir sebelum bulan/tahun yang dipilih (bisa minus)
    public static function sisaSebelum(User $user, int $bulan, int $tahun): int
    {
        $lalu = $user->salaryPeriods()
            ->where(fn ($q) => $q->where('tahun', '<', $tahun)
                ->orWhere(fn ($q) => $q->where('tahun', $tahun)->where('bulan', '<', $bulan)))
            ->orderByDesc('tahun')->orderByDesc('bulan')
            ->first();

        if (! $lalu) {
            return 0;
        }

        return (int) round($lalu->gaji + $lalu->sisa_bawaan - $lalu->transactions()->sum('nominal'));
    }
}
