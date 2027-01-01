<?php

namespace App\Http\Controllers;

use App\Models\SalaryPeriod;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class ApiController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)
            || ! $user->is_active || $user->role !== 'user') {
            return response()->json(['message' => 'Email atau password salah, atau akun tidak diizinkan.'], 401);
        }

        if ($user->must_change_password) {
            return response()->json(['message' => 'Ganti password lewat web terlebih dahulu.'], 403);
        }

        return response()->json(['token' => $user->createToken('api')->plainTextToken]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }

    public function periods(Request $request)
    {
        $periods = $request->user()->salaryPeriods()
            ->withSum('transactions', 'nominal')
            ->orderByDesc('tahun')->orderByDesc('bulan')
            ->get()
            ->map(fn ($p) => $this->ringkas($p));

        return response()->json(['data' => $periods]);
    }

    public function period(SalaryPeriod $period)
    {
        Gate::authorize('view', $period);
        $period->loadSum('transactions', 'nominal');

        $pakai = $period->transactions()
            ->selectRaw('pos, SUM(nominal) as total')
            ->groupBy('pos')
            ->pluck('total', 'pos');

        $pos = [];
        foreach (array_keys(Transaction::POS) as $key) {
            $alokasi = (int) $period->{"alokasi_$key"};
            $terpakai = (int) ($pakai[$key] ?? 0);
            $pos[$key] = ['alokasi' => $alokasi, 'terpakai' => $terpakai, 'sisa' => $alokasi - $terpakai];
        }

        return response()->json(['data' => $this->ringkas($period) + ['pos' => $pos]]);
    }

    private function ringkas(SalaryPeriod $p): array
    {
        $total = (int) ($p->gaji + $p->sisa_bawaan);
        $terpakai = (int) $p->transactions_sum_nominal;

        return [
            'id' => $p->id,
            'periode' => $p->label(),
            'gaji' => (int) $p->gaji,
            'sisa_bulan_lalu' => (int) $p->sisa_bawaan,
            'total' => $total,
            'terpakai' => $terpakai,
            'sisa' => $total - $terpakai,
        ];
    }
}
