<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('basvurus', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('ilan_id')->constrained('users')->nullOnDelete();
            $table->string('cv_yolu')->nullable()->after('on_yazi');
        });
    }

    public function down(): void
    {
        Schema::table('basvurus', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'cv_yolu']);
        });
    }
};