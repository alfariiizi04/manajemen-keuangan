<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    public const POS = [
        'pokok' => 'Kebutuhan Pokok',
        'tabungan' => 'Tabungan Wajib',
        'darurat' => 'Dana Darurat',
        'lainnya' => 'Lainnya dan Keinginan',
    ];

    protected $fillable = ['salary_period_id', 'pos', 'tanggal', 'nominal', 'keterangan'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function salaryPeriod(): BelongsTo
    {
        return $this->belongsTo(SalaryPeriod::class);
    }
}
