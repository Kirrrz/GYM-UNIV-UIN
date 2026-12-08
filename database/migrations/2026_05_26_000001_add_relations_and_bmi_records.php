<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            if (! Schema::hasColumn('members', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('members', 'expires_at')) {
                $table->date('expires_at')->nullable()->after('joined_at');
            }
        });

        Schema::table('gym_visits', function (Blueprint $table) {
            if (! Schema::hasColumn('gym_visits', 'member_id')) {
                $table->foreignId('member_id')->nullable()->after('id')->constrained('members')->nullOnDelete();
            }
        });

        if (! Schema::hasTable('bmi_records')) {
            Schema::create('bmi_records', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('name', 120);
                $table->unsignedTinyInteger('age');
                $table->string('gender', 30);
                $table->decimal('height', 5, 1);
                $table->decimal('weight', 5, 1);
                $table->decimal('target_weight', 5, 1);
                $table->string('activity', 50);
                $table->decimal('bmi', 4, 1);
                $table->string('category', 40);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bmi_records');

        Schema::table('gym_visits', function (Blueprint $table) {
            if (Schema::hasColumn('gym_visits', 'member_id')) {
                $table->dropConstrainedForeignId('member_id');
            }
        });

        Schema::table('members', function (Blueprint $table) {
            if (Schema::hasColumn('members', 'expires_at')) {
                $table->dropColumn('expires_at');
            }
            if (Schema::hasColumn('members', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};
