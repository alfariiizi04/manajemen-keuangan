@extends('layouts.app')
@section('title', 'Periode Gaji')
@section('content')
<div class="mb-4 flex items-center justify-between">
    <h2 class="text-2xl font-bold">Periode Gaji</h2>
    <a href="{{ route('periods.create') }}" class="rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">+ Tambah</a>
</div>
<form class="mb-4 flex gap-2">
    <input type="number" name="tahun" value="{{ request('tahun') }}" placeholder="Filter tahun" class="rounded border bg-white px-3 py-2">
    <button class="rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">Cari</button>
</form>
<div class="overflow-x-auto rounded-lg bg-white shadow">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-slate-100">
            <tr>@foreach (['Periode', 'Gaji', 'Sisa lalu', 'Total', 'Terpakai', 'Sisa', 'Aksi'] as $h)<th class="px-4 py-3">{{ $h }}</th>@endforeach</tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
        @forelse ($periods as $p)
            @php
                $total = $p->gaji + $p->sisa_bawaan;
                $pakai = $p->transactions_sum_nominal ?? 0;
            @endphp
            <tr>
                <td class="px-4 py-3 font-semibold">{{ $p->label() }}</td>
                @foreach ([$p->gaji, $p->sisa_bawaan, $total, $pakai, $total - $pakai] as $n)
                    <td class="px-4 py-3">Rp {{ number_format($n, 0, ',', '.') }}</td>
                @endforeach
                <td class="flex gap-3 px-4 py-3">
                    <a href="{{ route('transactions.index', ['period' => $p->id]) }}" class="text-slate-700">Catatan</a>
                    <a href="{{ route('periods.edit', $p) }}" class="text-blue-600">Ubah</a>
                    <form method="POST" action="{{ route('periods.destroy', $p) }}" onsubmit="return confirm('Hapus periode ini beserta semua catatannya?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">Belum ada periode gaji.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $periods->links() }}</div>
@endsection
