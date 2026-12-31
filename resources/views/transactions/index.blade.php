@extends('layouts.app')
@section('title', 'Catatan')
@section('content')
<div class="mb-4 flex items-center justify-between">
    <h2 class="text-2xl font-bold">Catatan</h2>
    <a href="{{ route('transactions.create') }}" class="rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">+ Tambah</a>
</div>
<form class="mb-4 flex flex-wrap gap-2">
    <select name="period" class="rounded border bg-white px-3 py-2">
        <option value="">Semua periode</option>
        @foreach ($periods as $p)
            <option value="{{ $p->id }}" @selected(request('period') == $p->id)>{{ $p->label() }}</option>
        @endforeach
    </select>
    <select name="pos" class="rounded border bg-white px-3 py-2">
        <option value="">Semua pos</option>
        @foreach (\App\Models\Transaction::POS as $key => $nama)
            <option value="{{ $key }}" @selected(request('pos') === $key)>{{ $nama }}</option>
        @endforeach
    </select>
    <input name="cari" value="{{ request('cari') }}" placeholder="Cari keterangan..." class="rounded border bg-white px-3 py-2">
    <button class="rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">Filter</button>
</form>
<div class="overflow-x-auto rounded-lg bg-white shadow">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-slate-100">
            <tr>@foreach (['Tanggal', 'Periode', 'Pos', 'Keterangan', 'Nominal', 'Aksi'] as $h)<th class="px-4 py-3">{{ $h }}</th>@endforeach</tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
        @forelse ($transactions as $t)
            <tr>
                <td class="px-4 py-3">{{ $t->tanggal->format('d/m/Y') }}</td>
                <td class="px-4 py-3">{{ $t->salaryPeriod->label() }}</td>
                <td class="px-4 py-3">{{ \App\Models\Transaction::POS[$t->pos] }}</td>
                <td class="px-4 py-3">{{ $t->keterangan ?? '-' }}</td>
                <td class="px-4 py-3">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                <td class="flex gap-3 px-4 py-3">
                    <a href="{{ route('transactions.edit', $t) }}" class="text-blue-600">Ubah</a>
                    <form method="POST" action="{{ route('transactions.destroy', $t) }}" onsubmit="return confirm('Hapus catatan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada catatan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $transactions->links() }}</div>
@endsection
