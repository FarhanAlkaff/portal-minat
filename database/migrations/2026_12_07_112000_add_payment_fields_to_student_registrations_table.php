<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->string('payment_status', 30)->default('Belum Bayar')->after('status')->index();
            $table->unsignedInteger('payment_amount')->default(300000)->after('payment_status');
            $table->string('payment_method', 30)->nullable()->after('payment_amount');
            $table->timestamp('paid_at')->nullable()->after('payment_method');
            $table->foreignId('paid_by')->nullable()->after('paid_at')->constrained('users')->nullOnDelete();
            $table->string('payment_note', 500)->nullable()->after('paid_by');
        });
    }

    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('paid_by');
            $table->dropColumn([
                'payment_status',
                'payment_amount',
                'payment_method',
                'paid_at',
                'payment_note',
            ]);
        });
    }
};
