<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        DB::table('roles')->delete();
        DB::table('model_has_permissions')->delete();

        $roles = array(
            array('name' => 'User', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'Super Admin', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
        );
        DB::table('roles')->insert($roles);
    }
}
