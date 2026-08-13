<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*

        |--------------------------------------------------------------------------
        | Super Admin / Owner
        |--------------------------------------------------------------------------
        */
        $admin = User::create([
            'name' => 'fadhilah',
            'email' => 'fadhil@example.com',
            'password' => Hash::make('password'), 
            'status' => 'approved',
            'is_active' => true,
        ]);

        
        $admin->detailUser()->create([
            'position' => 'Owner', 
        ]);

        $admin->assignRole('super_admin');

        /*

        |--------------------------------------------------------------------------
        | Intern User
        |--------------------------------------------------------------------------
        */
        $intern = User::create([
            'name' => 'Intern User',
            'email' => 'intern@example.com',
            'password' => Hash::make('password'),
            'status' => 'pending',
            'is_active' => true,
        ]);

        //
        $intern->detailUser()->create([
            'position' => 'Internship',
            //data pendidikan
            'pendidikan' => 'Universitas',
            'institusi' => 'Universitas Contoh',
            'semester' => '6',
            //preferensi magang
            'preferensi_kerja' => 'Keduanya',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonths(3)->toDateString(),
            //Keahlian
            'Skills' => 'PHP, Laravel, JavaScript',
            'Prestasi' => 'Juara 1 Lomba Coding',
            'Project' => 'Aplikasi Manajemen Tugas',
        ]);

        $intern->assignRole('panel_user');
    }
}
