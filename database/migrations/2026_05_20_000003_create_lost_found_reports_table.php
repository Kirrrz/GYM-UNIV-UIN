<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lost_found_reports', function (Blueprint $table) {
            $table->id();
            $table->string('reporter_name');
            $table->string('nim')->nullable();
            $table->string('item_name');
            $table->string('last_location');
            $table->text('description');
            $table->enum('status', ['hilang', 'ditemukan', 'dikembalikan'])->default('hilang');
            $table->dateTime('reported_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lost_found_reports');
    }
};
