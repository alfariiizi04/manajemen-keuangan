<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function dashboard()
    {
        $pengguna = User::where('role', 'user');

        return view('admin.dashboard', [
            'total' => (clone $pengguna)->count(),
            'aktif' => (clone $pengguna)->where('is_active', true)->count(),
            'nonaktif' => (clone $pengguna)->where('is_active', false)->count(),
            'baru' => (clone $pengguna)->where('created_at', '>=', now()->startOfMonth())->count(),
        ]);
    }

    public function index(Request $request)
    {
        $users = User::where('role', 'user')
            ->when($request->filled('cari'), function ($q) use ($request) {
                $cari = '%' . $request->string('cari') . '%';
                $q->where(fn ($q) => $q->where('name', 'like', $cari)->orWhere('email', 'like', $cari));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->input('status') === 'aktif'))
            ->orderBy('name')
            ->paginate(10)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function toggle(User $user)
    {
        abort_unless($user->role === 'user', 404);

        $user->is_active = ! $user->is_active;
        $user->save();

        return back()->with('success', 'Status akun ' . $user->name . ' diubah.');
    }

    public function reset(User $user)
    {
        abort_unless($user->role === 'user', 404);

        $sementara = Str::password(10, symbols: false);
        $user->password = $sementara; // di-hash oleh cast model
        $user->must_change_password = true;
        $user->save();

        return back()->with('success', 'Password sementara ' . $user->name . ': ' . $sementara . ' (hanya tampil sekali)');
    }
}
