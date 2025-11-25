<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Buat nullable dulu untuk handle data existing
            $table->foreignId('user_id')->after('id')->nullable()->constrained()->onDelete('cascade');
        });

        // Update tickets existing dengan user_id = 1 (admin)
        \DB::table('tickets')->update(['user_id' => 1]);

        // Set user_id menjadi required setelah data diupdate
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }

    public function down()
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};