@extends('layouts.guest')
@section('title', 'Login')
@section('content')
<h2 class="mb-4 text-xl font-bold">Masuk ke GajiKu</h2>
@error('email') <p class="mb-3 rounded bg-red-100 p-2 text-sm text-red-700">{{ $message }}</p> @enderror
<form method="POST" action="{{ route('login') }}" class="space-y-3">
    @csrf
    <label class="block text-sm font-semibold">Email
        <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded border px-3 py-2 font-normal">
    </label>
    <label class="block text-sm font-semibold">Password
        <input type="password" name="password" required class="mt-1 w-full rounded border px-3 py-2 font-normal">
    </label>
    <button class="w-full rounded bg-blue-600 py-2 font-semibold text-white hover:bg-blue-700">Masuk</button>
</form>
<p class="mt-4 text-sm">Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600">Daftar</a></p>
<p class="text-sm text-slate-500">Lupa kata sandi? Hubungi admin.</p>
@endsection
