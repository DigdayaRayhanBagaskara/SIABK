<?php

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\User::insert([
            [
                'name'  			=> 'Tenaga Pendidik Khusus',
                'email' 			=> 'tepenkhu@gmail.com',
                'password'		=> bcrypt('tepenkhu123'),
                'remember_token'	=> NULL,
                'level' 			=> 'tepenkhu',
                'created_at'      => \Carbon\Carbon::now(),
                'updated_at'      => \Carbon\Carbon::now()
            ]
        ]);
        \App\User::insert([
            [
                'name'  			=> 'Kepala Sekolah',
                'email' 			=> 'kepsek@gmail.com',
                'password'		=> bcrypt('kepsek123'),
                'remember_token'	=> NULL,
                'level' 			=> 'kepsek',
                'created_at'      => \Carbon\Carbon::now(),
                'updated_at'      => \Carbon\Carbon::now()
            ]
        ]);
        \App\User::insert([
            [
                'name'  			=> 'Orang Tua',
                'email' 			=> 'ortu@gmail.com',
                'password'		=> bcrypt('ortu1234'),
                'remember_token'	=> NULL,
                'level' 			=> 'ortu',
                'created_at'      => \Carbon\Carbon::now(),
                'updated_at'      => \Carbon\Carbon::now()
            ]
        ]);
        \App\User::insert([
            [
                'name'  			=> 'Koordinator',
                'email' 			=> 'koor@gmail.com',
                'password'		=> bcrypt('koor1234'),
                'remember_token'	=> NULL,
                'level' 			=> 'koor',
                'created_at'      => \Carbon\Carbon::now(),
                'updated_at'      => \Carbon\Carbon::now()
            ]
        ]);
    }
}
