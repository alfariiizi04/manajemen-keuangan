@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<div class="mb-4 flex items-center justify-between">
    <h2 class="text-2xl font-bold">Dashboard</h2>
    @if ($period)
        <form>
            <select name="period" onchange="this.form.submit()" class="rounded border bg-white px-3 py-2">
                @foreach ($periods as $p)
                    <option value="{{ $p->id }}" @selected($p->id === $period->id)>{{ $p->label() }}</option>
                @endforeach
            </select>
        </form>
    @endif
</div>
@if (! $period)
    <p class="rounded bg-white p-6 shadow">Belum ada data. <a href="{{ route('periods.create') }}" class="text-blue-600 underline">Tambah periode gaji</a> untuk memulai.</p>
@else
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([['Gaji', $period->gaji, 'text-slate-900'], ['Sisa bulan lalu', $period->sisa_bawaan, 'text-slate-900'], ['Pengeluaran', $pengeluaran, 'text-red-600'], ['Disisihkan', $disisihkan, 'text-green-600']] as [$judul, $nilai, $warna])
            <div class="rounded-lg bg-white p-5 shadow">
                <p class="text-sm text-slate-500">{{ $judul }}</p>
                <p class="mt-1 text-2xl font-bold {{ $warna }}">{{ $rp($nilai) }}</p>
            </div>
        @endforeach
    </div>
    <div class="mt-4 space-y-4 rounded-lg bg-white p-5 shadow">
        @foreach ($pos as $item)
            <div>
                <div class="flex justify-between text-sm">
                    <span class="font-semibold">{{ $item['nama'] }} <span class="font-normal text-slate-500">({{ $rp($item['alokasi']) }})</span></span>
                    <span class="{{ $item['sisa'] < 0 ? 'text-red-600' : '' }}">Sisa {{ $rp($item['sisa']) }}</span>
                </div>
                <div class="mt-1 h-2.5 rounded-full bg-slate-200">
                    <div class="h-2.5 rounded-full {{ $item['sisa'] < 0 ? 'bg-red-600' : 'bg-blue-600' }}" style="width: {{ $item['persen'] }}%"></div>
                </div>
            </div>
        @endforeach
    </div>
    @if ($batas !== null)
        <p class="mt-4 rounded-lg bg-blue-50 p-4">Batas belanja pokok harian: <b>{{ $rp($batas) }}</b>
            <span class="text-sm text-slate-500">(sisa {{ $sisaHari }} hari)</span></p>
    @endif
@endif
@endsection
