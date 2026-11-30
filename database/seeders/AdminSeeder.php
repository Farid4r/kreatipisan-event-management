<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        if (! $email || ! $password || ! env('ADMIN_NAME')) {
            return;
        }
        $user = User::firstOrCreate(['email' => $email], ['name' => env('ADMIN_NAME'), 'password' => Hash::make($password)]);
        $user->assignRole('admin');
    }
}
