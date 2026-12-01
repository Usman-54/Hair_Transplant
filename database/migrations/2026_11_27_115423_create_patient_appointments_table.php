<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_appointments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('doctor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('appointment_type')->nullable();
            $table->date('appointment_date');
            $table->time('appointment_time')->nullable();
            $table->string('location')->nullable();
            $table->text('notes')->nullable();

            $table->string('status')->default('scheduled');

            $table->timestamps();

            $table->index(['user_id', 'appointment_date']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_appointments');
    }
};