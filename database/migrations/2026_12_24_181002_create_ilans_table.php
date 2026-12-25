<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ilans', function (Blueprint $table) {
            $table->id();
            $table->string('baslik');
            $table->string('sirket');
            $table->string('sehir');
            $table->string('calisma_tipi')->default('Tam Zamanlı');
            $table->text('aciklama');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ilans');
    }
};