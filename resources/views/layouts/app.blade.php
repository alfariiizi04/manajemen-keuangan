<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - GajiKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen bg-slate-100">
    <aside id="sidebar" class="flex w-56 shrink-0 flex-col bg-slate-900 p-4 text-white">
        <h1 class="mb-6 text-2xl font-bold">GajiKu</h1>
        @php
            $menus = auth()->user()->isAdmin()
                ? ['Dashboard Admin', 'Kelola Pengguna', 'Ubah Password']
                : ['Dashboard', 'Periode Gaji', 'Catatan', 'Ubah Password'];
        @endphp
        <nav class="space-y-1 text-sm">
            @foreach ($menus as $menu)
                {{-- tautan selain dashboard diisi pada tahap berikutnya --}}
                <a href="{{ $loop->first ? route('dashboard') : '#' }}"
                   class="block rounded px-3 py-2 {{ $loop->first ? 'bg-blue-600' : 'hover:bg-slate-700' }}">{{ $menu }}</a>
            @endforeach
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button class="w-full rounded px-3 py-2 text-left text-sm hover:bg-slate-700">Logout</button>
        </form>
    </aside>
    <div class="min-w-0 flex-1">
        <header class="flex items-center justify-between border-b bg-white px-6 py-3">
            <button type="button" aria-label="Sembunyikan menu"
                    onclick="document.getElementById('sidebar').classList.toggle('hidden')">&#9776;</button>
            <span class="text-sm text-slate-600">{{ auth()->user()->name }}</span>
        </header>
        <main class="p-6">@yield('content')</main>
    </div>
</body>
</html>
