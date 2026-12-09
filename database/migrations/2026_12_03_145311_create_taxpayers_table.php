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
    Schema::create('taxpayers', function (Blueprint $table) {
        $table->id();
        $table->string('nopol', 15)->unique(); // Contoh: G 1234 ABC
        $table->string('chassis_last_5', 5);   // 5 digit nomor rangka terakhir
        $table->string('owner_name')->nullable();
        $table->date('tax_paid_date');         // Acuan batas maksimal klaim (misal +3 hari dari tanggal ini)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taxpayers');
    }
};
