<?php

namespace App\Http\Controllers;

use App\Models\SalaryPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SalaryPeriodController extends Controller
{
    private const PERSEN = ['pokok' => 45, 'tabungan' => 15, 'darurat' => 10, 'lainnya' => 30];

    public function index(Request $request)
    {
        $periods = $request->user()->salaryPeriods()
            ->withSum('transactions', 'nominal')
            ->when($request->filled('tahun'), fn ($q) => $q->where('tahun', $request->integer('tahun')))
            ->orderByDesc('tahun')->orderByDesc('bulan')
            ->paginate(10)->withQueryString();

        return view('periods.index', compact('periods'));
    }

    // langkah 1: isi bulan, tahun, gaji
    public function create()
    {
        return view('periods.form', ['period' => null]);
    }

    public function edit(SalaryPeriod $period)
    {
        Gate::authorize('update', $period);

        return view('periods.form', compact('period'));
    }

    // langkah 2: atur pos
    public function allocate(Request $request)
    {
        $period = null;

        if ($request->filled('period')) {
            $period = SalaryPeriod::findOrFail($request->integer('period'));
            Gate::authorize('update', $period);
        }

        $data = $request->validate($this->dasar($request, $period));
        [$sisa, $total] = $this->hitung($request, $data, $period);

        $saran = [];
        foreach (self::PERSEN as $pos => $persen) {
            $saran[$pos] = $period
                ? (int) $period->{"alokasi_$pos"}
                : intdiv($total * $persen, 100);
        }

        if (! $period) {
            // selisih pembulatan masuk ke pos keempat
            $saran['lainnya'] = $total - $saran['pokok'] - $saran['tabungan'] - $saran['darurat'];
        }

        return view('periods.allocate', compact('period', 'data', 'sisa', 'total', 'saran'));
    }

    public function store(Request $request)
    {
        $request->user()->salaryPeriods()->create($this->validasiSimpan($request, null));

        return redirect()->route('periods.index')->with('success', 'Periode gaji tersimpan.');
    }

    public function update(Request $request, SalaryPeriod $period)
    {
        Gate::authorize('update', $period);
        $period->update($this->validasiSimpan($request, $period));

        return redirect()->route('periods.index')->with('success', 'Periode gaji diperbarui.');
    }

    public function destroy(SalaryPeriod $period)
    {
        Gate::authorize('delete', $period);
        $period->delete(); // catatannya ikut terhapus

        return redirect()->route('periods.index')->with('success', 'Periode gaji dihapus.');
    }

    private function dasar(Request $request, ?SalaryPeriod $period): array
    {
        $rules = ['gaji' => ['required', 'integer', 'min:1', 'max:999999999999']];

        // bulan dan tahun tidak bisa diubah setelah disimpan
        if (! $period) {
            $rules['tahun'] = ['required', 'integer', 'between:2000,2100'];
            $rules['bulan'] = ['required', 'integer', 'between:1,12',
                Rule::unique('salary_periods')
                    ->where('user_id', $request->user()->id)
                    ->where('tahun', $request->integer('tahun'))];
        }

        return $rules;
    }

    private function hitung(Request $request, array $data, ?SalaryPeriod $period): array
    {
        $sisa = SalaryPeriod::sisaSebelum(
            $request->user(),
            (int) ($period->bulan ?? $data['bulan']),
            (int) ($period->tahun ?? $data['tahun']),
        );
        $total = (int) $data['gaji'] + $sisa;

        if ($total < 0) {
            throw ValidationException::withMessages([
                'gaji' => 'Gaji belum menutup minus bulan lalu (Rp ' . number_format(-$sisa, 0, ',', '.') . ').',
            ]);
        }

        return [$sisa, $total];
    }

    private function validasiSimpan(Request $request, ?SalaryPeriod $period): array
    {
        $rules = $this->dasar($request, $period);
        foreach (array_keys(self::PERSEN) as $pos) {
            $rules["alokasi_$pos"] = ['required', 'integer', 'min:0'];
        }

        $data = $request->validate($rules);
        [$sisa, $total] = $this->hitung($request, $data, $period);

        $jumlah = $data['alokasi_pokok'] + $data['alokasi_tabungan']
            + $data['alokasi_darurat'] + $data['alokasi_lainnya'];

        if ((int) $jumlah !== $total) {
            throw ValidationException::withMessages([
                'total' => 'Jumlah keempat pos Rp ' . number_format($jumlah, 0, ',', '.')
                    . ', seharusnya Rp ' . number_format($total, 0, ',', '.') . '.',
            ]);
        }

        return $data + ['sisa_bawaan' => $sisa];
    }
}
