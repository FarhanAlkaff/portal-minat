<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->boolean('is_alumni')->default(false)->after('verification_token')->index();
            $table->foreignId('source_student_id')->nullable()->after('is_alumni')->constrained('students')->nullOnDelete();
            $table->string('source_nis', 50)->nullable()->after('source_student_id');
        });
    }

    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('source_student_id');
            $table->dropColumn(['is_alumni', 'source_nis']);
        });
    }
};
