
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_reviews', function (Blueprint $table) {
            $table->id();

            $table->string('display_name', 80);
            $table->string('country', 100);
            $table->string('treatment', 100);

            $table->unsignedTinyInteger('rating');
            $table->text('review_text');

            $table->boolean('consent_to_publish')->default(false);

            $table->string('status', 20)->default('pending');
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'approved_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_reviews');
    }
};
