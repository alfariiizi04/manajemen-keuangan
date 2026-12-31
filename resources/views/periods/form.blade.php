@extends('layouts.app')
@section('title', 'Isi Gaji')
@section('content')
<h2 class="mb-1 text-2xl font-bold">{{ $period ? 'Ubah ' . $period->label() : 'Tambah Periode Gaji' }}</h2>
<p class="mb-4 text-sm text-slate-500">Langkah 1 dari 2: isi gaji</p>
<form action="{{ route('periods.allocate') }}" class="max-w-md space-y-3 rounded-lg bg-white p-6 shadow">
    @if ($period)
        <input type="hidden" name="period" value="{{ $period->id }}">
    @else
        <label class="block text-sm font-semibold">Bulan
            <select name="bulan" class="mt-1 w-full rounded border bg-white px-3 py-2 font-normal">
                @foreach (\App\Models\SalaryPeriod::BULAN as $no => $nama)
                    <option value="{{ $no }}" @selected(old('bulan', request('bulan', now()->month)) == $no)>{{ $nama }}</option>
                @endforeach
            </select>
        </label>
        @error('bulan') <p class="text-sm text-red-600">Periode bulan ini tidak valid atau sudah ada.</p> @enderror
        <label class="block text-sm font-semibold">Tahun
            <input type="number" name="tahun" value="{{ old('tahun', request('tahun', now()->year)) }}" required class="mt-1 w-full rounded border bg-white px-3 py-2 font-normal">
        </label>
        @error('tahun') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    @endif
    <label class="block text-sm font-semibold">Gaji (<span class="rupiah">Rp</span>)
        <input type="number" name="gaji" min="1" value="{{ old('gaji', $period ? (int) $period->gaji : '') }}" required class="mt-1 w-full rounded border bg-white px-3 py-2 font-normal">
    </label>
    @error('gaji') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    <button class="rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">Lanjut</button>
</form>
@endsection
