<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Riwayat (audit trail) pemberian bonus percobaan tes per sekolah.
 * Setiap kali admin menekan "Set" di halaman edit sekolah, satu baris dicatat:
 * siapa, kapan, berapa bonus, dan sampai kapan berlakunya.
 * State bonus yang sedang berlaku tetap di kolom schools.extra_attempts(_until).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_attempt_bonuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('extra_attempts');
            $table->timestamp('valid_until')->nullable();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_attempt_bonuses');
    }
};
