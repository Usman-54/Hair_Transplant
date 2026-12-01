
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('travel_informations', function (Blueprint $table) {
            $table->id();
            $table->string('category'); // Hotel, Airport Transfer, Transport
            $table->string('title');
            $table->text('description');
            $table->string('image')->nullable();
            $table->string('location')->nullable();
            $table->string('contact')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travel_informations');
    }
};
