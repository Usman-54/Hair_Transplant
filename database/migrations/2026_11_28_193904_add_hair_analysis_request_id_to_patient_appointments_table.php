
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add the column only if it does not already exist.
        if (!Schema::hasColumn('patient_appointments', 'hair_analysis_request_id')) {
            Schema::table('patient_appointments', function (Blueprint $table) {
                $table->unsignedBigInteger('hair_analysis_request_id')
                    ->nullable()
                    ->after('user_id');
            });
        }

        // Add the foreign key only if it does not already exist.
        $foreignKeyExists = DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'patient_appointments')
            ->where('COLUMN_NAME', 'hair_analysis_request_id')
            ->where('REFERENCED_TABLE_NAME', 'hair_analysis_requests')
            ->exists();

        if (!$foreignKeyExists) {
            Schema::table('patient_appointments', function (Blueprint $table) {
                $table->foreign('hair_analysis_request_id')
                    ->references('id')
                    ->on('hair_analysis_requests')
                    ->nullOnDelete();
            });
        }

        // Keep user_id nullable.
        Schema::table('patient_appointments', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('patient_appointments', function (Blueprint $table) {
            $table->dropForeign(['hair_analysis_request_id']);
            $table->dropColumn('hair_analysis_request_id');
        });
    }
};
