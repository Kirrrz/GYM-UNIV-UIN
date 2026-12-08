<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lost_found_reports', function (Blueprint $table) {
            $table->enum('report_type', ['barang_hilang', 'maintenance_alat'])->default('barang_hilang')->after('nim');
            $table->string('priority')->default('normal')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('lost_found_reports', function (Blueprint $table) {
            $table->dropColumn(['report_type', 'priority']);
        });
    }
};
