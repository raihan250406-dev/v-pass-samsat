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
    Schema::create('voucher_claims', function (Blueprint $table) {
        $table->id();
        $table->foreignId('taxpayer_id')->constrained('taxpayers')->onDelete('cascade');
        $table->foreignId('voucher_id')->constrained('vouchers')->onDelete('cascade');
        $table->string('redeem_code', 12)->unique(); // Kode unik untuk QR & input manual
        $table->enum('status', ['claimed', 'used', 'expired'])->default('claimed');
        $table->dateTime('claimed_at');              // Jam berapa WP klaim
        $table->dateTime('use_deadline');            // Batas maksimal digunakan (claimed_at + max_use_days)
        $table->dateTime('used_at')->nullable();     // Jam berapa WP pakai di kasir merchant
        $table->timestamps();

        // Mencegah 1 Nopol mengklaim voucher yang sama lebih dari 1 kali
        $table->unique(['taxpayer_id', 'voucher_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voucher_claims');
    }
};
