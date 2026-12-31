@extends('layouts.guest')
@section('title', 'Daftar')
@section('content')
<h2 class="mb-4 text-xl font-bold">Daftar Akun</h2>
<form method="POST" action="{{ route('register') }}" class="space-y-3">
    @csrf
    @foreach (['name' => ['Nama', 'text'], 'email' => ['Email', 'email'], 'password' => ['Password', 'password'], 'password_confirmation' => ['Ulangi password', 'password']] as $field => [$label, $type])
        <label class="block text-sm font-semibold">{{ $label }}
            <input type="{{ $type }}" name="{{ $field }}" value="{{ $type === 'password' ? '' : old($field) }}" required class="mt-1 w-full rounded border px-3 py-2 font-normal">
        </label>
        @error($field) <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    @endforeach
    <button class="w-full rounded bg-blue-600 py-2 font-semibold text-white hover:bg-blue-700">Daftar</button>
</form>
<p class="cursor-pointer mt-4 text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600">Masuk</a></p>
@endsection
