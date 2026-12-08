<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_code')->unique();
            $table->string('name');
            $table->string('nim')->unique();
            $table->enum('status', ['mahasiswa', 'dosen', 'tendik', 'umum'])->default('mahasiswa');
            $table->enum('package', ['harian', 'bulanan']);
            $table->enum('registration_type', ['baru', 'renewal'])->default('baru');
            $table->decimal('price', 12, 2);
            $table->date('joined_at');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
