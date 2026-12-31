<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $periods = $user->salaryPeriods()->orderByDesc('tahun')->orderByDesc('bulan')->get();

        // pilihan pengguna, lalu bulan berjalan, lalu periode terbaru
        $period = $request->filled('period')
            ? $user->salaryPeriods()->findOrFail($request->integer('period'))
            : ($periods->first(fn ($p) => $p->bulan === now()->month && $p->tahun === now()->year)
                ?? $periods->first());

        if (! $period) {
            return view('dashboard', ['period' => null]);
        }

        $pakai = $period->transactions()
            ->selectRaw('pos, SUM(nominal) as total')
            ->groupBy('pos')
            ->pluck('total', 'pos');

        $pos = [];
        foreach (Transaction::POS as $key => $nama) {
            $alokasi = (int) $period->{"alokasi_$key"};
            $terpakai = (int) ($pakai[$key] ?? 0);
            $pos[$key] = [
                'nama' => $nama,
                'alokasi' => $alokasi,
                'sisa' => $alokasi - $terpakai,
                'persen' => $alokasi > 0 ? min(100, (int) round($terpakai / $alokasi * 100)) : ($terpakai > 0 ? 100 : 0),
            ];
        }

        $disisihkan = (int) ($pakai['tabungan'] ?? 0);
        $pengeluaran = (int) $pakai->sum() - $disisihkan;

        // batas harian hanya untuk bulan berjalan; hari ini ikut dihitung
        $batas = null;
        $sisaHari = null;
        if ($period->bulan === now()->month && $period->tahun === now()->year) {
            $sisaHari = now()->daysInMonth - now()->day + 1;
            $batas = intdiv(max(0, $pos['pokok']['sisa']), $sisaHari);
        }

        return view('dashboard', compact('period', 'periods', 'pos', 'pengeluaran', 'disisihkan', 'batas', 'sisaHari'));
    }
}
