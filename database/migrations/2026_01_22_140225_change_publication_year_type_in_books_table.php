<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Untuk MySQL, ubah kolom publication_year menjadi INTEGER
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE books MODIFY publication_year INTEGER');
        }
        // Untuk database lain, jika tidak menggunakan MySQL, kita bisa menggunakan Schema::table
        else {
            Schema::table('books', function (Blueprint $table) {
                $table->integer('publication_year')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke tipe data asli, yaitu YEAR untuk MySQL.
        // Tapi karena rentang YEAR terbatas, kita pastikan tidak ada data di luar rentang.
        // Jika ada data di luar rentang, kita tidak bisa rollback dengan aman.
        // Jadi, kita kembalikan ke SMALLINT yang setara dengan YEAR dalam hal penyimpanan tahun, tetapi dengan rentang lebih luas.
        // Atau, jika kita yakin tidak ada data di luar rentang, kita bisa kembalikan ke YEAR.
        // Di sini, kita akan kembalikan ke SMALLINT agar aman.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE books MODIFY publication_year SMALLINT');
        } else {
            // Untuk database lain, kita ubah kembali ke smallInteger
            Schema::table('books', function (Blueprint $table) {
                $table->smallInteger('publication_year')->change();
            });
        }
    }
};