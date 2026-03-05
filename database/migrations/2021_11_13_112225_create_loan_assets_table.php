<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoanAssetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loan_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id');
            $table->string('ownership');
            $table->string('particular');
            $table->integer('quantity');
            $table->decimal('value', 12);
            $table->string('location');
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
        Schema::dropIfExists('loan_assets');
    }
}
