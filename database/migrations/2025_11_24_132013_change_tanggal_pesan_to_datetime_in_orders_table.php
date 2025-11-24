<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Mengubah kolom dari tipe data DATE menjadi DATETIME
            $table->dateTime('tanggal_pesan')->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Mengembalikan ke tipe data DATE jika migration di-rollback
            $table->date('tanggal_pesan')->change();
        });
    }
};