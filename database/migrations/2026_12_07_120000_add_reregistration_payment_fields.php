<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reregistration_fee_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grade_id')->nullable()->constrained('grades')->cascadeOnDelete();
            $table->foreignId('campus_id')->nullable()->constrained('campuses')->cascadeOnDelete();
            $table->string('bank_name', 100);
            $table->string('account_number', 100);
            $table->string('account_holder', 150);
            $table->unsignedBigInteger('amount')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('student_registrations', function (Blueprint $table) {
            $table->string('rereg_payment_status', 30)->default('Belum Bayar')->after('payment_note')->index();
            $table->unsignedBigInteger('rereg_payment_amount')->nullable()->after('rereg_payment_status');
            $table->string('rereg_payment_method', 30)->nullable()->after('rereg_payment_amount');
            $table->string('rereg_bank_name', 100)->nullable()->after('rereg_payment_method');
            $table->string('rereg_account_number', 100)->nullable()->after('rereg_bank_name');
            $table->timestamp('rereg_paid_at')->nullable()->after('rereg_account_number');
            $table->foreignId('rereg_paid_by')->nullable()->after('rereg_paid_at')->constrained('users')->nullOnDelete();
            $table->string('rereg_payment_note', 500)->nullable()->after('rereg_paid_by');
        });
    }

    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rereg_paid_by');
            $table->dropColumn([
                'rereg_payment_status',
                'rereg_payment_amount',
                'rereg_payment_method',
                'rereg_bank_name',
                'rereg_account_number',
                'rereg_paid_at',
                'rereg_payment_note',
            ]);
        });

        Schema::dropIfExists('reregistration_fee_configs');
    }
};
