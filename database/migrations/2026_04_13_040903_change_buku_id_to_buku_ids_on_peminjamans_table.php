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
        // Kosongkan tabel karena mengubah struktur data penting relasi
        \Illuminate\Support\Facades\DB::table('peminjamans')->truncate();

        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropForeign(['buku_id']);
            $table->dropColumn('buku_id');
            $table->json('buku_ids')->after('siswa_id')->nullable();
        });
    }

    public function down(): void
    {
        \Illuminate\Support\Facades\DB::table('peminjamans')->truncate();

        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn('buku_ids');
            $table->foreignId('buku_id')->after('siswa_id')->constrained('bukus')->onDelete('cascade');
        });
    }
};
