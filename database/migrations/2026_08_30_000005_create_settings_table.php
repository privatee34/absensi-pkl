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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('organization_name')->default('SESKOAD (Sekolah Staf dan Komando Angkatan Darat)');
            $table->time('attendance_start')->default('06:00:00');
            $table->time('attendance_end')->default('09:00:00');
            $table->time('checkout_start')->default('15:00:00');
            $table->double('allowed_latitude', 10, 8)->default(-6.92532609);
            $table->double('allowed_longitude', 11, 8)->default(107.62814470);
            $table->integer('allowed_radius')->default(200); // meters
            $table->boolean('gps_required')->default(true);
            $table->string('timezone')->default('Asia/Jakarta');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
