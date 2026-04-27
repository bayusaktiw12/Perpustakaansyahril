<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Anggota Perpustakaan',
            'email' => 'anggota@gmail.com',
            'password' => Hash::make('anggota'),
            'role' => 'anggota'
        ]);
    }
}