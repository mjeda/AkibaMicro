<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoanGuarantorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loan_guarantors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id');
            $table->string('guarantor_type')->default('None Family');
            $table->string('name');
            $table->integer('age');
            $table->string('contact');
            $table->string('relative_name')->nullable();
            $table->string('address');
            $table->string('permanent_address');
            $table->string('qualification')->nullable();
            $table->string('relation');
            $table->decimal('monthly_income', 12)->nullable();
            $table->decimal('monthly_expenditure', 12)->nullable();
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
        Schema::dropIfExists('loan_guarantors');
    }
}
