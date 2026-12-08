<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE lost_found_reports MODIFY status ENUM('terbuka','diproses','selesai','hilang','ditemukan','dikembalikan') DEFAULT 'terbuka'");
        } else {
            Schema::table('lost_found_reports', function (Blueprint $table) {
                $table->string('status', 30)->default('terbuka')->change();
            });
        }

        DB::table('lost_found_reports')->where('status', 'hilang')->update(['status' => 'terbuka']);
        DB::table('lost_found_reports')->where('status', 'ditemukan')->update(['status' => 'diproses']);
        DB::table('lost_found_reports')->where('status', 'dikembalikan')->update(['status' => 'selesai']);

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE lost_found_reports MODIFY status ENUM('terbuka','diproses','selesai') DEFAULT 'terbuka'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE lost_found_reports MODIFY status ENUM('hilang','ditemukan','dikembalikan') DEFAULT 'hilang'");
        }
    }
};
