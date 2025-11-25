<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Tambahkan kolom yang missing
            if (!Schema::hasColumn('tickets', 'title')) {
                $table->string('title')->after('id');
            }
            if (!Schema::hasColumn('tickets', 'description')) {
                $table->text('description')->after('title');
            }
            if (!Schema::hasColumn('tickets', 'priority')) {
                $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium')->after('description');
            }
            if (!Schema::hasColumn('tickets', 'status')) {
                $table->enum('status', ['open', 'in_progress', 'resolved', 'closed'])->default('open')->after('priority');
            }
        });
    }

    public function down()
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Optional: remove columns if rolling back
            $table->dropColumn(['title', 'description', 'priority', 'status']);
        });
    }
};