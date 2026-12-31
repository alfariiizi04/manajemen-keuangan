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
            // '#' = halaman dibuat pada tahap berikutnya
            $menus = auth()->user()->isAdmin()
                ? ['Dashboard Admin' => 'admin.dashboard', 'Kelola Pengguna' => 'admin.users.index', 'Ubah Password' => 'password.edit']
                : ['Dashboard' => 'dashboard', 'Periode Gaji' => 'periods.index', 'Catatan' => 'transactions.index', 'Ubah Password' => 'password.edit'];
        @endphp
        <nav class="space-y-1 text-sm">
            @foreach ($menus as $label => $route)
                <a href="{{ $route ? route($route) : '#' }}"
                   class="block rounded px-3 py-2 {{ $route && request()->routeIs($route, str_replace('.index', '.*', $route)) ? 'bg-blue-600' : 'hover:bg-slate-700' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button class="w-full rounded px-3 py-2 text-left text-sm hover:bg-slate-700">Logout</button>
        </form>
    </aside>
    <div class="min-w-0 flex-1">
        <header class="flex items-center justify-between border-b border-slate-200 bg-white px-6 py-3">
            <button type="button" aria-label="Sembunyikan menu"
                    onclick="document.getElementById('sidebar').classList.toggle('hidden')">&#9776;</button>
            <span class="text-sm text-slate-600">{{ auth()->user()->name }}</span>
        </header>
        <main class="p-6">
            @if (session('success'))
                <p class="mb-4 rounded bg-green-100 p-3 text-sm text-green-700">{{ session('success') }}</p>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
