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
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('attendance_date');
            
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();

            $table->double('check_in_latitude', 10, 8)->nullable();
            $table->double('check_in_longitude', 11, 8)->nullable();
            $table->double('check_in_accuracy', 8, 2)->nullable();

            $table->double('check_out_latitude', 10, 8)->nullable();
            $table->double('check_out_longitude', 11, 8)->nullable();
            $table->double('check_out_accuracy', 8, 2)->nullable();

            $table->string('status')->default('present'); // present, permission, sick, absent
            $table->text('notes')->nullable();
            
            $table->timestamps();

            $table->unique(['user_id', 'attendance_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
};
