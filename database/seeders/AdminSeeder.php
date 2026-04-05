<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Kesariya Admin',
            'email' => 'admin@kesariyagold.in', // Use your desired email
            'password' => Hash::make('123456!'), // Change this immediately!
        ]);
    }
}
