<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('tickets', function (Blueprint $table) {
        $table->string('id', 20)->primary();
        $table->string('judul', 255);
        $table->enum('kategori_tiket', ['incident', 'request']);
        $table->string('kategori', 255);
        $table->enum('prioritas', ['low', 'medium', 'high', 'urgent']);
        $table->text('deskripsi');
        $table->enum('status', ['New', 'Assign', 'In Progress', 'Pending', 'Resolved', 'Closed'])->default('New');
        $table->string('assigned_to', 255)->nullable();
        $table->datetime('TTO')->nullable();
        $table->datetime('TTR')->nullable();
        $table->timestamps();
    });
}
};