
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_treatment_plans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('doctor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('treatment_type')->nullable();
            $table->string('technique')->nullable();
            $table->unsignedInteger('estimated_grafts')->nullable();

            $table->date('treatment_date')->nullable();

            $table->text('treatment_goals')->nullable();
            $table->text('donor_area_assessment')->nullable();
            $table->longText('clinical_notes')->nullable();

            $table->string('status')->default('awaiting_consultation');

            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_treatment_plans');
    }
};
