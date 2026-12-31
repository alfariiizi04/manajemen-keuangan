@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('content')
<h2 class="mb-4 text-2xl font-bold">Kelola Pengguna</h2>
<form class="mb-4 flex flex-wrap gap-2">
    <input name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau email..." class="rounded border bg-white px-3 py-2">
    <select name="status" class="rounded border bg-white px-3 py-2">
        <option value="">Semua status</option>
        <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
        <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
    </select>
    <button class="rounded bg-blue-600 px-4 py-2 font-semibold text-white">Cari</button>
</form>
<div class="overflow-x-auto rounded-lg bg-white shadow">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-slate-100">
            <tr>@foreach (['Nama', 'Email', 'Status', 'Aksi'] as $h)<th class="px-4 py-3">{{ $h }}</th>@endforeach</tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
        @forelse ($users as $u)
            <tr>
                <td class="px-4 py-3">{{ $u->name }}</td>
                <td class="px-4 py-3">{{ $u->email }}</td>
                <td class="px-4 py-3">
                    <span class="rounded px-2 py-1 {{ $u->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </td>
                <td class="flex gap-3 px-4 py-3">
                    <form method="POST" action="{{ route('admin.users.password', $u) }}" onsubmit="return confirm('Reset password akun ini?')">
                        @csrf @method('PATCH')
                        <button class="text-blue-600">Reset password</button>
                    </form>
                    <form method="POST" action="{{ route('admin.users.status', $u) }}" onsubmit="return confirm('Ubah status akun ini?')">
                        @csrf @method('PATCH')
                        <button class="{{ $u->is_active ? 'text-red-600' : 'text-green-600' }}">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Tidak ada pengguna.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
