<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('basvurus', function (Blueprint $table) {
            $table->string('durum')->default('İnceleniyor')->after('cv_yolu');
        });
    }

    public function down(): void
    {
        Schema::table('basvurus', function (Blueprint $table) {
            $table->dropColumn('durum');
        });
    }
};