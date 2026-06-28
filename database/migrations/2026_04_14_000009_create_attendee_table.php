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
        Schema::create('attendee', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_detail_id')->constrained('order_detail')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('kode_tiket')->unique();
            $table->string('barcode_image');
            $table->enum('status_checkin', ['belum', 'sudah'])->default('belum');
            $table->dateTime('waktu_checkin')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendee');
    }
};
