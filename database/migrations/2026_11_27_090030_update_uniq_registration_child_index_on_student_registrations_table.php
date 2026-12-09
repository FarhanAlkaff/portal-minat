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
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->dropUnique('uniq_registration_child');
            $table->unique(
                ['normalized_name', 'birth_date', 'grade_id', 'academic_year_id', 'campus_id'],
                'uniq_registration_child'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->dropUnique('uniq_registration_child');
            $table->unique(
                ['normalized_name', 'birth_date', 'grade_id', 'academic_year_id'],
                'uniq_registration_child'
            );
        });
    }
};
