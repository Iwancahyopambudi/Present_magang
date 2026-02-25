<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('works', function (Blueprint $table) {

            // Hapus kolom lama
            $table->dropColumn('description');

            // Tambah kolom baru
            $table->string('mentor')->after('title');
            $table->string('category')->after('mentor');
            $table->text('keterangan')->after('category');
            $table->string('file_path')->nullable()->after('keterangan');
        });
    }

    public function down(): void
    {
        Schema::table('works', function (Blueprint $table) {

            $table->text('description');

            $table->dropColumn([
                'mentor',
                'category',
                'keterangan',
                'file_path'
            ]);
        });
    }
};
