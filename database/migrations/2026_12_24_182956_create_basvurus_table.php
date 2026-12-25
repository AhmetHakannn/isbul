<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('basvurus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ilan_id')->constrained('ilans')->onDelete('cascade');
            $table->string('ad_soyad');
            $table->string('eposta');
            $table->string('telefon');
            $table->text('on_yazi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('basvurus');
    }
};