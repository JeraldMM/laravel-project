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
        Schema::create('system_administrators', function (Blueprint $table) {
            $table->id('admin_ID');
            $table->unsignedBigInteger('equipment_ID');
            $table->string('name');
            $table->timestamps();

            $table->foreign('equipment_ID')->references('equipment_ID')->on('equipment_records')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_administrators');
    }
};
