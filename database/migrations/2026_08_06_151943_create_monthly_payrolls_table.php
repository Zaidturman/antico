<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monthly_payrolls', function (Blueprint $table) {
            $table->id();
            $table->integer('year');
            $table->integer('month'); // 1-12
            $table->boolean('is_paid')->default(false);
            $table->decimal('amount_received', 10, 2)->nullable();
            $table->timestamps();

            $table->unique(['year', 'month']); // شهر واحد فقط لكل سنة
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monthly_payrolls');
    }
};