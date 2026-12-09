<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->string('observation_result_file', 255)->nullable()->after('observation_result');
            $table->timestamp('observation_result_uploaded_at')->nullable()->after('observation_result_file');
            $table->foreignId('observation_result_uploaded_by')->nullable()->after('observation_result_uploaded_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('observation_result_uploaded_by');
            $table->dropColumn(['observation_result_file', 'observation_result_uploaded_at']);
        });
    }
};
