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
        Schema::table('pelanggarans', function (Blueprint $table) {
            $table->dropForeign(['jenis_pelanggaran_id']);
        });

        Schema::table('pelanggarans', function (Blueprint $table) {
            $table->unsignedBigInteger('jenis_pelanggaran_id')->nullable()->change();
            $table->string('nama_pelanggaran')->nullable()->after('jenis_pelanggaran_id');
            $table->foreign('jenis_pelanggaran_id')
                ->references('id')
                ->on('jenis_pelanggarans');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelanggarans', function (Blueprint $table) {
            $table->dropForeign(['jenis_pelanggaran_id']);
        });

        Schema::table('pelanggarans', function (Blueprint $table) {
            $table->dropColumn('nama_pelanggaran');
            $table->unsignedBigInteger('jenis_pelanggaran_id')->nullable(false)->change();
            $table->foreign('jenis_pelanggaran_id')
                ->references('id')
                ->on('jenis_pelanggarans');
        });
    }
};
