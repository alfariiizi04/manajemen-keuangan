<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@gajiku.test']);

        if (! $admin->exists) {
            $admin->name = 'Admin';
            $admin->password = 'GantiSaya123'; // otomatis di-hash, ganti sebelum dipakai
            $admin->role = 'admin';
            $admin->save();
        }
    }
}
