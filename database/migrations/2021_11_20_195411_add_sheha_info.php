<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddShehaInfo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrowers', function (Blueprint $table) {
            $table->string('sheha_name')->after('street')->nullable();
            $table->string('sheha_phone')->after('sheha_name')->nullable();
            $table->string('sheha_email')->after('sheha_phone')->nullable();
            //next of kin
            $table->string('kin_name')->nullable()->after('sheha_email');
            $table->string('kin_address')->nullable()->after('kin_name');
            $table->string('kin_phone')->nullable()->after('kin_address');
            $table->string('kin_relation')->nullable()->after('kin_phone');
            $table->string('kin2_name')->nullable()->after('kin_relation');
            $table->string('kin2_address')->nullable()->after('kin2_name');
            $table->string('kin2_phone')->nullable()->after('kin2_address');
            $table->string('kin2_relation')->nullable()->after('kin2_phone');

            $table->string('image')->after('kin2_phone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('borrowers', function (Blueprint $table) {
            $table->dropColumn('sheha_name');
            $table->dropColumn('sheha_phone');
            $table->dropColumn('sheha_email');
            $table->dropColumn('kin_name');
            $table->dropColumn('kin_address');
            $table->dropColumn('kin_phone');
            $table->dropColumn('kin_relation');
            $table->dropColumn('kin2_name');
            $table->dropColumn('kin2_address');
            $table->dropColumn('kin2_phone');
            $table->dropColumn('kin2_relation');
            $table->dropColumn('image');
        });
    }
}
