<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjaman', 'user_id')) $table->unsignedBigInteger('user_id')->nullable()->index();
            if (!Schema::hasColumn('peminjaman', 'tanggal_pinjam')) $table->date('tanggal_pinjam')->nullable();
            if (!Schema::hasColumn('peminjaman', 'tanggal_kembali')) $table->date('tanggal_kembali')->nullable();
            if (!Schema::hasColumn('peminjaman', 'status')) $table->string('status', 30)->default('menunggu');
            if (!Schema::hasColumn('peminjaman', 'catatan')) $table->text('catatan')->nullable();
        });

        Schema::table('peminjaman_item', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjaman_item', 'peminjaman_id')) $table->unsignedBigInteger('peminjaman_id')->nullable()->index();
            if (!Schema::hasColumn('peminjaman_item', 'buku_id')) $table->unsignedBigInteger('buku_id')->nullable()->index();
            if (!Schema::hasColumn('peminjaman_item', 'denda')) $table->unsignedBigInteger('denda')->default(0);
            if (!Schema::hasColumn('peminjaman_item', 'tanggal_kembali_aktual')) $table->date('tanggal_kembali_aktual')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman_item', function (Blueprint $table) {
            foreach (['peminjaman_id', 'buku_id', 'denda', 'tanggal_kembali_aktual'] as $column) {
                if (Schema::hasColumn('peminjaman_item', $column)) $table->dropColumn($column);
            }
        });

        Schema::table('peminjaman', function (Blueprint $table) {
            foreach (['user_id', 'tanggal_pinjam', 'tanggal_kembali', 'status', 'catatan'] as $column) {
                if (Schema::hasColumn('peminjaman', $column)) $table->dropColumn($column);
            }
        });
    }
};
