@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h2 class="mb-4 text-2xl font-bold">Dashboard Admin</h2>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach (['Total pengguna' => $total, 'Akun aktif' => $aktif, 'Akun nonaktif' => $nonaktif, 'Pendaftar bulan ini' => $baru] as $judul => $nilai)
        <div class="rounded-lg bg-white p-5 shadow">
            <p class="text-sm text-slate-500">{{ $judul }}</p>
            <p class="mt-1 text-3xl font-bold text-blue-600">{{ $nilai }}</p>
        </div>
    @endforeach
</div>
@endsection
