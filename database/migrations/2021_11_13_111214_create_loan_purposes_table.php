<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoanPurposesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loan_purposes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type'); //Loan purpose option from option table
            $table->foreignId('loan_id');
            $table->string('title');
            $table->string('address');
            $table->boolean('rented')->default(false);
            $table->boolean('tax_payer')->default(false);
            $table->string('tin')->nullable();
            $table->string('experience')->nullable();
            $table->string('license_no')->nullable();
            $table->date('license_expire')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('bank_branch')->nullable();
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
        Schema::dropIfExists('loan_purposes');
    }
}
