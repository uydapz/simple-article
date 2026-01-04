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
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->boolean('type');
            $table->string('ident');
            $table->string('no_telp');
            $table->string('konten');
            $table->boolean('confirm');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
