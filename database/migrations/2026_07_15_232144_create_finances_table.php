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
        Schema::create('finances', function (Blueprint $table) {
            $table->id();
            $table->date('transaction_date'); // Tanggal transaksi
            $table->enum('type', ['income', 'expense']); // Tipe: Pemasukan atau Pengeluaran
            $table->integer('amount'); // Nominal uang
            $table->string('description'); // Keterangan (cth: "DP Project A", "Beli Domain")
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finances');
    }
};
