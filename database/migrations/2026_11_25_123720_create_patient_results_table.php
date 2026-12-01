
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_results', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('patient_code')->unique();
            $table->string('title');
            $table->string('treatment');
            $table->unsignedInteger('graft_count')->nullable();
            $table->unsignedInteger('follow_up_months')->nullable();
            $table->string('before_image');
            $table->string('after_image');
            $table->text('summary');

            $table->boolean('consent_given')->default(false);
            $table->boolean('clinically_reviewed')->default(false);
            $table->boolean('is_published')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_results');
    }
};
