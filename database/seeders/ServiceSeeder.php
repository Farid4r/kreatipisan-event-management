<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Wedding Organizer', 'Photography', 'Videography', 'Wedding Content Creator'] as $name) {
            Service::firstOrCreate(['slug' => str($name)->slug()], ['name' => $name, 'description' => null, 'base_price' => 0, 'is_active' => false]);
        }
    }
}
