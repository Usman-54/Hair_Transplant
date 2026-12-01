<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hair_analysis_requests', function (Blueprint $table) {
            $table->id();

            // Patient information
            $table->string('name', 150);
            $table->string('email', 255)->index();
            $table->string('phone', 30);
            $table->string('country', 100);

            // Hair analysis answers
            $table->string('gender', 40);
            $table->string('hair_loss_duration', 50);
            $table->json('hair_loss_areas');
            $table->boolean('previous_transplant');

            // Contact preference
            $table->string('contact_method', 30);

            // Consent records
            $table->boolean('consent_given')->default(false);
            $table->timestamp('consented_at')->nullable();
            $table->string('consent_version', 30)->nullable();

            // Admin management
            $table->string('status', 30)->default('pending');
            $table->text('admin_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hair_analysis_requests');
    }
};
