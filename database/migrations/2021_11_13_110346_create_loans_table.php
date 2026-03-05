<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrower_id');
            $table->string('current_address')->nullable();
            $table->string('qualification')->nullable();
            $table->integer('family_members')->nullable();
            $table->decimal('family_income',12)->nullable();
            $table->decimal('family_expenditure',12)->nullable();
            $table->decimal('loan_amount', 12)->nullable();
            $table->decimal('loan_term')->nullable();
            $table->decimal('loan_rate')->nullable();
            $table->string('status')->default('CREATED');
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
        Schema::dropIfExists('loans');
    }
}
