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
        Schema::create('lending_requests', function (Blueprint $table) {
            $table->id('request_ID');
            $table->unsignedBigInteger('borrower_ID');
            $table->unsignedBigInteger('equipment_ID');
            $table->unsignedBigInteger('approver_ID');
            $table->date('request_date');
            $table->text('purpose');
            $table->date('return_date')->nullable();
            $table->enum('status', ['pending', 'approved', 'declined']);
            $table->timestamps();

            $table->foreign('borrower_ID')->references('borrower_ID')->on('borrowers')->onDelete('cascade');
            $table->foreign('equipment_ID')->references('equipment_ID')->on('equipment_records')->onDelete('cascade');
            $table->foreign('approver_ID')->references('approver_ID')->on('approvers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lending_requests');
    }
};
