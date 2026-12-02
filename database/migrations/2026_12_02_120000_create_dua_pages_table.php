<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dua_pages', function (Blueprint $table) {
            $table->id();
            $table->string('need_name');
            $table->date('prayed_on')->nullable();
            $table->boolean('after_salah')->default(false);
            $table->boolean('hands_raised')->default(false);
            $table->string('salah_name');
            $table->boolean('private')->default(false);
            $table->text('words')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dua_pages');
    }
};
