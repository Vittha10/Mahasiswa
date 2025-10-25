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
        Schema::table('table_matkul', function (Blueprint $table) {
            $table->foreignId('dosen_id')->references('id')->on('table_dosen')->onDelete('cascade')->onUpdate('cascade')->after('jurusan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_matkul', function (Blueprint $table) {
            //
        });
    }
};
