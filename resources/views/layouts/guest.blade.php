<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - GajiKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 p-4">
    <div class="grid w-full max-w-3xl overflow-hidden rounded-xl bg-white shadow md:grid-cols-2">
        <div class="flex flex-col items-center justify-center bg-blue-100 p-8 text-center">
            <h1 class="text-4xl font-bold text-slate-900">GajiKu</h1>
            <p class="mt-2 text-slate-700">Sistem Pengelolaan Gaji Bulanan</p>
        </div>
        <div class="p-8">@yield('content')</div>
    </div>
</body>
</html>
