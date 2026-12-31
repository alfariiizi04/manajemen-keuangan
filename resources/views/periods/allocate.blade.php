@extends('layouts.app')
@section('title', 'Pembagian Gaji')
@section('content')
<h2 class="mb-1 text-2xl font-bold">Pembagian Gaji</h2>
<p class="mb-4 text-sm text-slate-500">Langkah 2 dari 2: atur pos</p>
<div class="max-w-md space-y-3 rounded-lg bg-white p-6 shadow">
    <p class="rounded bg-blue-50 p-3 text-sm">
        Gaji Rp {{ number_format($data['gaji'], 0, ',', '.') }} + sisa lalu Rp {{ number_format($sisa, 0, ',', '.') }}
        = <b>Rp {{ number_format($total, 0, ',', '.') }}</b>
    </p>
    @error('total') <p class="rounded bg-red-100 p-3 text-sm text-red-700">{{ $message }}</p> @enderror
    <form method="POST" action="{{ $period ? route('periods.update', $period) : route('periods.store') }}" class="space-y-3" onsubmit="return confirm('Simpan pembagian ini?')">
        @csrf
        @if ($period) @method('PUT') @endif
        @foreach ($data as $name => $value)
            <input type="hidden" name="{{ $name }}" value="{{ $value }}">
        @endforeach
        @foreach (\App\Models\Transaction::POS as $pos => $nama)
            <label class="block text-sm font-semibold">{{ $nama }}
                <input type="number" name="alokasi_{{ $pos }}" min="0" value="{{ old('alokasi_' . $pos, $saran[$pos]) }}" required class="mt-1 w-full rounded border bg-white px-3 py-2 font-normal">
            </label>
        @endforeach
        <a href="{{ $period ? route('periods.edit', $period) : route('periods.create') }}" class="mr-3 text-sm text-slate-600">Kembali</a>
        <button class="rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">Simpan</button>
    </form>
</div>
@endsection
