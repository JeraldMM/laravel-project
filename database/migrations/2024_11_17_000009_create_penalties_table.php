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
        Schema::create('penalties', function (Blueprint $table) {
            $table->id('penalty_ID');
            $table->unsignedBigInteger('lendingRecord_ID');
            $table->string('penalty_type');
            $table->decimal('amount', 8, 2);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('lendingRecord_ID')->references('lendingRecord_ID')->on('records')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penalties');
    }
};
