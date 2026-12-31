<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');
            $table->decimal('gaji', 15, 2);
            $table->decimal('sisa_bawaan', 15, 2)->default(0);
            $table->decimal('alokasi_pokok', 15, 2);
            $table->decimal('alokasi_tabungan', 15, 2);
            $table->decimal('alokasi_darurat', 15, 2);
            $table->decimal('alokasi_lainnya', 15, 2);
            $table->timestamps();
            $table->unique(['user_id', 'bulan', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_periods');
    }
};
