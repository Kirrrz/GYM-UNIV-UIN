<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('status');
            $table->string('email')->nullable()->after('phone');
            $table->string('gender')->nullable()->after('email');
            $table->date('birth_date')->nullable()->after('gender');
            $table->text('address')->nullable()->after('birth_date');
            $table->string('duration')->default('1 bulan')->after('registration_type');
            $table->string('payment_method')->default('QRIS')->after('duration');
            $table->string('payment_status')->default('Menunggu Verifikasi')->after('payment_method');
            $table->date('paid_at')->nullable()->after('payment_status');
            $table->string('payment_proof')->nullable()->after('paid_at');
            $table->text('admin_note')->nullable()->after('payment_proof');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'email',
                'gender',
                'birth_date',
                'address',
                'duration',
                'payment_method',
                'payment_status',
                'paid_at',
                'payment_proof',
                'admin_note',
            ]);
        });
    }
};
