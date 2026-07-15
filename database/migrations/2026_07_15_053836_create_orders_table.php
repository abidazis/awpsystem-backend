<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('client_name'); // Nama pemesan/klien
            $table->string('project_name'); // Nama project/layanan AWP
            $table->integer('total_price'); // Harga kesepakatan (untuk fitur keuangan nanti)
            $table->enum('progress_status', ['pending', 'in_progress', 'testing', 'completed'])->default('pending'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
