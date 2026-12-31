@extends('layouts.app')
@section('title', 'Ubah Password')
@section('content')
<h2 class="mb-4 text-2xl font-bold">Ubah Password</h2>
@if (auth()->user()->must_change_password)
    <p class="mb-4 rounded bg-yellow-100 p-3 text-sm text-yellow-800">Password Anda baru direset. Ganti terlebih dahulu.</p>
@endif
<form method="POST" action="{{ route('password.update') }}" class="max-w-md space-y-3 rounded-lg bg-white p-6 shadow">
    @csrf
    @method('PUT')
    @foreach (['current_password' => 'Password lama', 'password' => 'Password baru', 'password_confirmation' => 'Ulangi password baru'] as $field => $label)
        <label class="block text-sm font-semibold">{{ $label }}
            <input type="password" name="{{ $field }}" required class="mt-1 w-full rounded border px-3 py-2 font-normal">
        </label>
        @error($field) <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    @endforeach
    <button class="rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">Simpan</button>
</form>
@endsection
