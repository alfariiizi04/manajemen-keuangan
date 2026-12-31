<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::with('salaryPeriod')
            // hanya catatan milik pengguna yang login
            ->whereHas('salaryPeriod', fn ($q) => $q->where('user_id', $request->user()->id))
            ->when($request->filled('period'), fn ($q) => $q->where('salary_period_id', $request->integer('period')))
            ->when($request->filled('pos'), fn ($q) => $q->where('pos', $request->string('pos')->toString()))
            ->when($request->filled('cari'), fn ($q) => $q->where('keterangan', 'like', '%' . $request->string('cari') . '%'))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('transactions.index', ['transactions' => $transactions, 'periods' => $this->periods($request)]);
    }

    public function create(Request $request)
    {
        return view('transactions.form', ['transaction' => new Transaction, 'periods' => $this->periods($request)]);
    }

    public function store(Request $request)
    {
        Transaction::create($this->validasi($request));

        return redirect()->route('transactions.index')->with('success', 'Catatan tersimpan.');
    }

    public function edit(Request $request, Transaction $transaction)
    {
        Gate::authorize('update', $transaction);

        return view('transactions.form', ['transaction' => $transaction, 'periods' => $this->periods($request)]);
    }

    public function update(Request $request, Transaction $transaction)
    {
        Gate::authorize('update', $transaction);
        $transaction->update($this->validasi($request));

        return redirect()->route('transactions.index')->with('success', 'Catatan diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        Gate::authorize('delete', $transaction);
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Catatan dihapus.');
    }

    private function periods(Request $request)
    {
        return $request->user()->salaryPeriods()->orderByDesc('tahun')->orderByDesc('bulan')->get();
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'salary_period_id' => ['required', Rule::exists('salary_periods', 'id')->where('user_id', $request->user()->id)],
            'pos' => ['required', Rule::in(array_keys(Transaction::POS))],
            'tanggal' => ['required', 'date'],
            'nominal' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
