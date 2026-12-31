@extends('layouts.app')
@section('title', 'Form Catatan')
@section('content')
<h2 class="mb-4 text-2xl font-bold">{{ $transaction->exists ? 'Ubah Catatan' : 'Tambah Catatan' }}</h2>
@if ($periods->isEmpty())
    <p class="rounded bg-yellow-100 p-3 text-sm">Buat <a href="{{ route('periods.create') }}" class="underline">periode gaji</a> terlebih dahulu.</p>
@else
<form method="POST" action="{{ $transaction->exists ? route('transactions.update', $transaction) : route('transactions.store') }}" class="max-w-md space-y-3 rounded-lg bg-white p-6 shadow">
    @csrf
    @if ($transaction->exists) @method('PUT') @endif
    <label class="block text-sm font-semibold">Periode gaji
        <select name="salary_period_id" class="mt-1 w-full rounded border bg-white px-3 py-2 font-normal">
            @foreach ($periods as $p)
                <option value="{{ $p->id }}" @selected(old('salary_period_id', $transaction->salary_period_id) == $p->id)>{{ $p->label() }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm font-semibold">Pos
        <select name="pos" class="mt-1 w-full rounded border bg-white px-3 py-2 font-normal">
            @foreach (\App\Models\Transaction::POS as $key => $nama)
                <option value="{{ $key }}" @selected(old('pos', $transaction->pos) === $key)>{{ $nama }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm font-semibold">Tanggal
        <input type="date" name="tanggal" value="{{ old('tanggal', $transaction->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="mt-1 w-full rounded border bg-white px-3 py-2 font-normal">
    </label>
    <label class="block text-sm font-semibold">Nominal (Rp, tanpa titik)
        <input type="number" name="nominal" min="1" value="{{ old('nominal', $transaction->nominal ? (int) $transaction->nominal : '') }}" required class="mt-1 w-full rounded border bg-white px-3 py-2 font-normal">
    </label>
    <label class="block text-sm font-semibold">Keterangan (opsional)
        <input name="keterangan" maxlength="255" value="{{ old('keterangan', $transaction->keterangan) }}" class="mt-1 w-full rounded border bg-white px-3 py-2 font-normal">
    </label>
    @foreach ($errors->all() as $error)
        <p class="text-sm text-red-600">{{ $error }}</p>
    @endforeach
    <button class="rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">Simpan</button>
    <a href="{{ route('transactions.index') }}" class="ml-3 text-sm text-slate-600">Batal</a>
</form>
@endif
@endsection
