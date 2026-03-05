<?php

namespace Database\Seeders;

use App\Models\client;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeed extends Seeder
{
    public function run()
    {
        DB::table("users")->delete();
        DB::table("clients")->delete();

        $client =  client::create([
            'name' => 'Default Client'
        ]);

        $admin = User::create([
            'name' => 'super admin',
            'username' => 'admin',
            'email_verified_at' => today(),
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin12'),
            'client_id' => $client->id
        ]);
        $admin->assignRole('Super Admin');
    }
}
