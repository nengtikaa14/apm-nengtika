<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // DIPERBAIKI: Mengubah '-' menjadi '=' dan '->' menjadi '=>'
        $dataNewAdmin = [
            'nik'           => '123456',
            'name'          => 'neng tika',
            'jeniskelamin'  => 'Perempuan',
            'alamat'        => 'Jl.Indonesia Raya',
            'notelepon'     => '0814444444',
            'role'          => 'Admin',
            'email'         => 'nengtikaadyy@gmail.com',
            'password'      => bcrypt('123456')
        ];

        User::create($dataNewAdmin);
    }
    public function signoutadmin(Request $request)
    {
        $request ->session()->invalidate();
        $request ->session()->regenerate();
        return redirect('/loginadmin');
        
    }
}