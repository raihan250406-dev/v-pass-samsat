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
    Schema::create('vouchers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('merchant_id')->constrained('users')->onDelete('cascade');
        $table->string('title');
        $table->text('description')->nullable();
        $table->string('discount_label'); // Contoh: "Diskon 20%" atau "Gratis Es Teh"
        $table->integer('quota');         // Jumlah maksimal voucher
        $table->integer('claimed_count')->default(0);
        
        // Aturan Batas Waktu
        $table->integer('max_claim_days')->default(3); // Maksimal diklaim X hari setelah bayar pajak
        $table->integer('max_use_days')->default(4);   // Maksimal digunakan X hari setelah diklaim
        $table->dateTime('valid_until')->nullable();   // Batas akhir program voucher dari merchant
        
        // Approval Admin
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
