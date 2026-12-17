<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_days', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->enum('mode', ['off', 'morning', 'evening', 'both'])->default('off');
            $table->time('m_start')->nullable();
            $table->time('m_end')->nullable();
            $table->time('e_start')->nullable();
            $table->time('e_end')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_days');
    }
};
