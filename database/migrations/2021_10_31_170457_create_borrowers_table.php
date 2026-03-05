<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBorrowersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('borrowers', function (Blueprint $table) {
            $table->id();
            $table->string('account_no');
            $table->foreignId('type_id');
            $table->string('name');
            $table->string('gender');
            $table->string('occupation');
            $table->string('email')->nullable();
            $table->string('phone1');
            $table->string('phone2')->nullable();
            $table->string('dob')->nullable();
            $table->string('address');
            $table->string('street');
            $table->string('business_address')->nullable();
            $table->string('house_number')->nullable();
            $table->string('source_income')->nullable();
            $table->foreignId('branch_id');
            $table->foreignId('user_id');
            $table->foreignId('client_id')->default(1)->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('borrowers');
    }
}
