<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('permissions')->delete();

        $permissions = array(
            //Dashboard
            array('name' => 'full dashboard', 'group' => 'dashboard', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),

            //Finance
            array('name' => 'view entries', 'group' => 'finance', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'create entry', 'group' => 'finance', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'manage incomes', 'group' => 'finance', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'create income', 'group' => 'finance', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'delete income', 'group' => 'finance', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'manage expenses', 'group' => 'finance', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'create expense', 'group' => 'finance', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'delete expense', 'group' => 'finance', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'process expense', 'group' => 'finance', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'bank transfer', 'group' => 'finance', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),

            //reports
            array('name' => 'borrowers ledger', 'group' => 'reports', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'outstanding loans', 'group' => 'reports', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'overdue repayments', 'group' => 'reports', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'account summary', 'group' => 'reports', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'collection', 'group' => 'reports', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'collection details', 'group' => 'reports', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'P/L statement', 'group' => 'reports', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'balance Sheet', 'group' => 'reports', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'trial Balance', 'group' => 'reports', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),

            //branches
            array('name' => 'manage branches', 'group' => 'branches', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'create branch', 'group' => 'branches', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'show branch', 'group' => 'branches', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'edit branch', 'group' => 'branches', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'delete branch', 'group' => 'branches', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),

            //assets
            array('name' => 'manage assets', 'group' => 'assets', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'create asset', 'group' => 'assets', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'show asset', 'group' => 'assets', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'edit asset', 'group' => 'assets', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'delete asset', 'group' => 'assets', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),

            //borrowers
            array('name' => 'manage borrowers', 'group' => 'borrowers', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'create borrower', 'group' => 'borrowers', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'show borrower', 'group' => 'borrowers', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'edit borrower', 'group' => 'borrowers', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'delete borrower', 'group' => 'borrowers', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),

            //accounts
            array('name' => 'manage accounts', 'group' => 'accounts', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'create account', 'group' => 'accounts', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'show account', 'group' => 'accounts', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'edit account', 'group' => 'accounts', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'delete account', 'group' => 'accounts', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),

            //messages
            array('name' => 'sending messages', 'group' => 'messages', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),

            //products
            array('name' => 'manage products', 'group' => 'products', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'create product', 'group' => 'products', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'show product', 'group' => 'products', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'edit product', 'group' => 'products', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'delete product', 'group' => 'products', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),

            //people
            array('name' => 'manage people', 'group' => 'people', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'create person', 'group' => 'people', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'show person', 'group' => 'people', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'edit person', 'group' => 'people', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'delete person', 'group' => 'people', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),

            //options
            array('name' => 'manage options', 'group' => 'options', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'create option', 'group' => 'options', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'show option', 'group' => 'options', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'edit option', 'group' => 'options', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'delete option', 'group' => 'options', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),


            //users
            array('name' => 'manage users', 'group' => 'users', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'create user', 'group' => 'users', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'edit user', 'group' => 'users', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'user permissions', 'group' => 'users', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'block user', 'group' => 'users', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),

            //Loans
            array('name' => 'manage loan applications', 'group' => 'Loan/Loan Application', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'create loan', 'group' => 'Loan/Loan Application', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'show loan', 'group' => 'Loan/Loan Application', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'edit loan', 'group' => 'Loan/Loan Application', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'process loan', 'group' => 'Loan/Loan Application', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'grant loan', 'group' => 'Loan/Loan Application', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'comment loan', 'group' => 'Loan/Loan Application', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
            array('name' => 'loan calculator', 'group' => 'Loan/Loan Application', 'guard_name' => 'web', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()),
        );

        DB::table('permissions')->insert($permissions);
    }
}
